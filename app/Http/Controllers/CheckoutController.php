<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Price;
use App\Helpers\OrderHelper;
use App\Services\AccountAllocationService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    /**
     * Show checkout confirmation page (supports POST from package selector & GET on refresh/error back).
     */
    public function show(Request $request)
    {
        $rawPriceId = $request->input('price_id');
        if ($rawPriceId === null || $rawPriceId === '') {
            $rawPriceId = $request->hasSession() ? $request->session()->get('checkout_price_id') : null;
        }

        if ($rawPriceId === null || $rawPriceId === '' || ! is_numeric($rawPriceId)) {
            if ($request->isMethod('get')) {
                return redirect()->route('home');
            }
            $request->validate(['price_id' => 'required|integer']);
        }

        $price = Price::find((int) $rawPriceId);
        if (! $price) {
            if ($request->hasSession()) {
                $request->session()->forget('checkout_price_id');
            }
            if ($request->isMethod('get')) {
                return redirect()->route('home')->with('error', 'Gói thuê không tồn tại hoặc đã thay đổi.');
            }
            abort(404);
        }

        if ($request->hasSession()) {
            $request->session()->put('checkout_price_id', (int) $price->id);
            if ($request->filled('bank')) {
                $request->session()->put('checkout_bank', strtoupper(trim((string) $request->input('bank'))));
            }
        }

        $accountsAvailable = \App\Models\Account::available()->count() > 0;
        $availableBanks = OrderHelper::getAvailableBanks();
        $preferredBank = $request->input('bank')
            ?? ($request->hasSession() ? $request->session()->get('checkout_bank') : null);
        $selectedBank = $availableBanks !== []
            ? OrderHelper::getBankInfo($preferredBank)
            : null;

        return view('checkout', [
            'price' => $price,
            'packageName' => OrderHelper::displayPackageName($price->hours),
            'formattedPrice' => OrderHelper::formatMoney($price->getEffectivePrice()),
            'accountsAvailable' => $accountsAvailable,
            'availableBanks' => $availableBanks,
            'selectedBank' => $selectedBank,
        ]);
    }

    /**
     * Create order and redirect to Pay2S payment.
     */
    public function create(Request $request)
    {
        $request->validate([
            'price_id' => 'required|integer',
            'recaptcha_token' => 'required|string',
            'customer_email' => 'nullable|email|max:255',
            'bank' => 'nullable|string|max:20',
        ]);

        $ipAddress = OrderHelper::getClientIP();

        // === SECURITY ===

        // 1. Blocked IPs
        $blockedIps = config('app.blocked_ips', ['42.119.229.100']);
        if (in_array($ipAddress, $blockedIps)) {
            abort(403, 'Access denied.');
        }

        // 2. Verify reCAPTCHA v3
        $this->verifyRecaptcha($request->recaptcha_token, $ipAddress);

        // 3. Rate limiting with DB lock
        $this->checkRateLimit($ipAddress);

        // === CREATE ORDER ===

        $price = Price::findOrFail($request->price_id);
        $amount = $price->getEffectivePrice();

        if ($amount < 1000 || $amount > 10000000000) {
            abort(400, 'Số tiền thuê không hợp lệ.');
        }

        // 4. Check if there are available accounts BEFORE creating order
        $availableCount = \App\Models\Account::available()->count();

        if ($request->hasSession()) {
            $request->session()->put('checkout_price_id', (int) $price->id);
        }

        if ($availableCount === 0) {
            return back()->withInput()->with('error', 'Hiện tại đã hết tài khoản trống. Vui lòng liên hệ admin Zalo 0777333763 để cấp thêm tài khoản.');
        }

        if (OrderHelper::getAvailableBanks() === []) {
            return back()->withInput()->with('error', 'Hệ thống tạm thời chưa bật ngân hàng nhận tiền. Vui lòng liên hệ admin.');
        }

        $selectedBank = OrderHelper::getBankInfo($request->input('bank'));

        // Generate unique tracking code
        $trackingCode = $this->generateUniqueTrackingCode();

        // Insert order
        $orderId = DB::table('orders')->insertGetId([
            'tracking_code' => $trackingCode,
            'hours' => $price->hours,
            'amount' => $amount,
            'status' => 'pending',
            'created_at' => now(),
            'ip_address' => $ipAddress,
            'customer_email' => $request->input('customer_email'),
        ]);

        DB::table('orders')->where('id', $orderId)->update(['order_code' => $orderId]);

        // Fetch created order to pass to Telegram (deferred after response on HTTP)
        $order = Order::find($orderId);
        if ($order) {
            $notifyNew = static function () use ($order, $orderId): void {
                try {
                    TelegramService::notifyNewOrder($order);
                } catch (\Throwable $e) {
                    Log::error("Telegram notify failed for order {$orderId}: " . $e->getMessage());
                }
            };

            if (app()->runningInConsole() || app()->runningUnitTests()) {
                $notifyNew();
            } else {
                app()->terminating($notifyNew);
            }
        }

        // === Pay2S API (registers IPN webhook for automatic bank transaction matching) ===
        $gateway = $this->createPay2sGateway($orderId, $trackingCode, $amount, $selectedBank['bank_code']);

        if (! $gateway) {
            DB::table('orders')->where('id', $orderId)->delete();
            return back()->withInput()->with('error', 'Tạo link thanh toán thất bại. Vui lòng thử lại.');
        }

        if ($request->hasSession()) {
            $request->session()->put('pending_order_redirect', $trackingCode);
            $request->session()->put("pay2s_order_meta:{$trackingCode}", [
                'bank_code' => $gateway['bank_code'],
                'pay_url' => $gateway['pay_url'],
                'qr_image' => $gateway['qr_image'],
                'registered_banks' => [
                    $gateway['bank_code'] => [
                        'pay_url' => $gateway['pay_url'],
                        'qr_image' => $gateway['qr_image'],
                    ],
                ],
            ]);
        }

        // Warm Pay2S gateway URL in background after response flush (zero user latency)
        $payUrlToWarm = $gateway['pay_url'];
        if (! app()->runningInConsole() && ! app()->runningUnitTests() && $payUrlToWarm !== '') {
            app()->terminating(static function () use ($payUrlToWarm): void {
                try {
                    Http::timeout(3)->get($payUrlToWarm);
                } catch (\Throwable) {
                    // Best-effort warm only
                }
            });
        }

        return redirect()->route('checkout.payment', [
            'code' => $trackingCode,
            'bank' => $gateway['bank_code'],
        ]);
    }

    /**
     * On-site QR payment page — keeps customer on unlocktool.us with live 2s polling
     * so payment completion always auto-jumps immediately to /order-status.
     */
    public function payment(Request $request, string $code)
    {
        $trackingCode = strtoupper(trim($code));
        $order = Order::with('account')->where('tracking_code', $trackingCode)->first();

        if (! $order) {
            return redirect('/')->with('error', 'Không tìm thấy đơn hàng.');
        }

        if (in_array($order->status, ['paid', 'completed'], true)) {
            if ($request->hasSession() && $request->session()->get('pending_order_redirect') === $order->tracking_code) {
                $request->session()->forget('pending_order_redirect');
            }

            return redirect()->route('order.status', ['orderCode' => $order->tracking_code]);
        }

        if ($order->status !== 'pending') {
            return redirect('/')->with('error', 'Đơn hàng này đã hết hạn hoặc bị hủy. Vui lòng tạo đơn mới.');
        }

        $availableBanks = OrderHelper::getAvailableBanks();
        if ($availableBanks === []) {
            return redirect('/')->with('error', 'Hệ thống tạm thời bảo trì cổng ngân hàng. Vui lòng liên hệ admin.');
        }

        $metaKey = "pay2s_order_meta:{$order->tracking_code}";
        $meta = $request->hasSession() ? (array) $request->session()->get($metaKey, []) : [];
        $registeredBanks = (array) ($meta['registered_banks'] ?? []);

        $requestedBank = $request->query('bank')
            ? strtoupper(trim((string) $request->query('bank')))
            : ($meta['bank_code'] ?? null);

        $bankInfo = OrderHelper::getBankInfo($requestedBank);
        $activeBankCode = $bankInfo['bank_code'];

        // If customer switches to another bank on the QR screen, register that bank with Pay2S too
        if (! isset($registeredBanks[$activeBankCode])) {
            try {
                $switchOrderRef = $registeredBanks === []
                    ? $order->id
                    : ($order->id . '_' . strtolower($activeBankCode));
                $switchedGateway = $this->createPay2sGateway(
                    $switchOrderRef,
                    $order->tracking_code,
                    (int) $order->amount,
                    $activeBankCode
                );
                if ($switchedGateway && $switchedGateway['bank_code'] === $activeBankCode) {
                    $registeredBanks[$activeBankCode] = [
                        'pay_url' => $switchedGateway['pay_url'],
                        'qr_image' => $switchedGateway['qr_image'],
                    ];
                    $meta['bank_code'] = $activeBankCode;
                    $meta['registered_banks'] = $registeredBanks;
                    if ($request->hasSession()) {
                        $request->session()->put($metaKey, $meta);
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("Pay2S bank switch registration skipped for {$order->tracking_code}: " . $e->getMessage());
            }
        }

        $vietQrUrl = OrderHelper::generateQRUrl((int) $order->amount, $order->tracking_code, $activeBankCode);
        $qrImage = $registeredBanks[$activeBankCode]['qr_image'] ?? null;
        if (! is_string($qrImage) || trim($qrImage) === '') {
            $qrImage = $vietQrUrl;
        }

        $expiresAt = $order->created_at
            ? $order->created_at->copy()->addMinutes(15)
            : now()->addMinutes(15);
        if ($expiresAt->isPast()) {
            $expiresAt = now()->addMinutes(10);
        }

        return response()
            ->view('payment', [
                'order' => $order,
                'packageName' => OrderHelper::displayPackageName((int) $order->hours),
                'formattedAmount' => OrderHelper::formatMoney((int) $order->amount),
                'bankInfo' => $bankInfo,
                'availableBanks' => $availableBanks,
                'qrImage' => $qrImage,
                'vietQrFallback' => $vietQrUrl,
                'expiresTimestamp' => $expiresAt->timestamp,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    // === Private Methods ===

    private function verifyRecaptcha(string $token, string $ip): void
    {
        $secret = config('services.recaptcha.secret_key');

        try {
            $response = Http::timeout(5)
                ->asForm()
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $ip,
                ]);

            $result = $response->json();
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA verify request failed: ' . $e->getMessage());
            abort(403, 'Phát hiện hành vi bất thường. Vui lòng thử lại.');
        }

        if (! ($result['success'] ?? false) || ($result['score'] ?? 0) < 0.5) {
            abort(403, 'Phát hiện hành vi bất thường. Vui lòng thử lại.');
        }
    }

    private function checkRateLimit(string $ip): void
    {
        DB::beginTransaction();
        try {
            // Max 3 orders per minute
            $oneMinAgo = now()->subMinute();
            $count1min = DB::table('orders')
                ->where('ip_address', $ip)
                ->where('created_at', '>=', $oneMinAgo)
                ->lockForUpdate()
                ->count();

            if ($count1min >= 3) {
                DB::rollBack();
                abort(429, 'Bạn chỉ được tạo tối đa 3 đơn hàng mỗi phút.');
            }

            // Max 10 pending orders per hour
            $oneHourAgo = now()->subHour();
            $pendingCount = DB::table('orders')
                ->where('ip_address', $ip)
                ->where('status', 'pending')
                ->where('created_at', '>=', $oneHourAgo)
                ->lockForUpdate()
                ->count();

            if ($pendingCount >= 10) {
                DB::rollBack();
                abort(429, 'Quá nhiều đơn hàng chờ thanh toán. Vui lòng đợi 60 phút.');
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function generateUniqueTrackingCode(): string
    {
        $maxAttempts = 10;
        for ($i = 0; $i < $maxAttempts; $i++) {
            $code = OrderHelper::generateTrackingCode();
            $exists = DB::table('orders')->where('tracking_code', $code)->exists();
            if (!$exists) return $code;
        }
        // Fallback
        return 'DH' . date('dm') . time() % 1000000;
    }

    /**
     * Register payment order on Pay2S Collection Link API so Pay2S sends IPN to /webhook/pay2s.
     *
     * @param int|string $orderId
     * @return array{pay_url: string, bank_code: string, qr_image: ?string}|null
     */
    private function createPay2sGateway(int|string $orderId, string $trackingCode, int $amount, ?string $preferredBankCode = null): ?array
    {
        $accessKey = config('services.pay2s.access_key');
        $secretKey = config('services.pay2s.secret_key');
        $partnerCode = config('services.pay2s.partner_code');
        $merchantName = config('services.pay2s.merchant_name');

        $returnUrl = url("/order-status?token={$trackingCode}&orderCode={$orderId}");
        $ipnUrl = url('/webhook/pay2s');

        $availableBanks = OrderHelper::getAvailableBanks();
        if ($availableBanks === []) {
            Log::error('Pay2S create failed: no payment bank account is enabled.');
            return null;
        }

        $primaryBank = OrderHelper::getBankInfo($preferredBankCode);
        $candidateBanks = [$primaryBank['bank_code'] => $primaryBank];
        foreach ($availableBanks as $code => $bank) {
            if (! isset($candidateBanks[$code])) {
                $candidateBanks[$code] = $bank;
            }
        }

        $attempt = 0;
        foreach ($candidateBanks as $code => $bank) {
            $requestId = time() . ($attempt > 0 ? '_' . $attempt : '');
            $attempt++;

            $bankList = [[
                'account_number' => $bank['account'],
                'bank_id' => $bank['pay2s_bank_id'] ?? strtolower($code),
            ]];

            $rawHash = "accessKey={$accessKey}&amount={$amount}&bankAccounts=Array&ipnUrl={$ipnUrl}&orderId={$orderId}&orderInfo={$trackingCode}&partnerCode={$partnerCode}&redirectUrl={$returnUrl}&requestId={$requestId}&requestType=pay2s";
            $signature = hash_hmac('sha256', $rawHash, $secretKey);

            $payload = [
                'accessKey' => $accessKey,
                'partnerCode' => $partnerCode,
                'partnerName' => $merchantName,
                'requestId' => $requestId,
                'amount' => $amount,
                'orderId' => $orderId,
                'orderInfo' => $trackingCode,
                'orderType' => 'pay2s',
                'bankAccounts' => $bankList,
                'redirectUrl' => $returnUrl,
                'ipnUrl' => $ipnUrl,
                'requestType' => 'pay2s',
                'signature' => $signature,
            ];

            try {
                $response = Http::timeout(10)
                    ->asJson()
                    ->post('https://payment.pay2s.vn/v2/gateway/api/create', $payload);

                $result = $response->json();
            } catch (\Throwable $e) {
                Log::error("Pay2S create request failed for bank {$code}: " . $e->getMessage());
                continue;
            }

            if (is_array($result) && (! isset($result['status']) || $result['status'] != false) && ! empty($result['payUrl'])) {
                $qrFromPay2s = null;
                if (! empty($result['qrList'][0]['qrCode']) && is_string($result['qrList'][0]['qrCode'])) {
                    $qrFromPay2s = $result['qrList'][0]['qrCode'];
                } elseif (! empty($result['qrList'][0]['qrUrl']) && is_string($result['qrList'][0]['qrUrl'])) {
                    $qrFromPay2s = $result['qrList'][0]['qrUrl'];
                } elseif (! empty($result['qrCode']) && is_string($result['qrCode'])) {
                    $qrFromPay2s = $result['qrCode'];
                } elseif (! empty($result['qrUrl']) && is_string($result['qrUrl'])) {
                    $qrFromPay2s = $result['qrUrl'];
                }

                return [
                    'pay_url' => (string) $result['payUrl'],
                    'bank_code' => strtoupper((string) $code),
                    'qr_image' => $qrFromPay2s,
                ];
            }

            Log::error("Pay2S create failed for bank {$code}: " . ($result['message'] ?? 'Unknown'), is_array($result) ? $result : []);
        }

        return null;
    }
}
