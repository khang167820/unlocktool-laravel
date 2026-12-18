<?php

namespace App\Http\Controllers;

use App\Helpers\OrderHelper;
use App\Models\Order;
use App\Services\AccountAllocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Order status page (after payment redirect or manual lookup).
     */
    public function status(Request $request)
    {
        $callbackParams = $this->extractQueryAndPay2sParams($request);

        $cleanCode = static function ($value): ?string {
            if (! is_scalar($value)) {
                return null;
            }
            $trimmed = trim(explode('?', (string) $value, 2)[0]);

            return $trimmed !== '' ? $trimmed : null;
        };

        // Support ?token=, ?orderCode=, and Pay2S callback ?orderInfo= / ?orderId=
        $trackingCode = $cleanCode($callbackParams['token'] ?? null)
            ?? $cleanCode($callbackParams['orderInfo'] ?? null);
        $orderCode = $cleanCode($callbackParams['orderCode'] ?? null)
            ?? $cleanCode($callbackParams['orderId'] ?? null);

        if (! $trackingCode && ! $orderCode) {
            return redirect('/')->with('error', 'Mã đơn hàng không hợp lệ.');
        }

        $order = null;
        if ($trackingCode) {
            $order = Order::with('account')->where('tracking_code', $trackingCode)->first();
        }
        if (! $order && $orderCode) {
            $order = Order::with('account')->where('tracking_code', $orderCode)->first();

            if (! $order && ctype_digit($orderCode)) {
                $numericId = (int) $orderCode;
                $order = Order::with('account')->find($numericId)
                    ?? Order::with('account')->where('order_code', $numericId)->first();
            }
        }

        if (! $order) {
            return redirect('/')->with('error', 'Không tìm thấy đơn hàng.');
        }

        if ($request->hasSession() && $request->session()->get('pending_order_redirect') === $order->tracking_code) {
            $request->session()->forget('pending_order_redirect');
        }

        // Safety net: if customer returns from Pay2S with a valid signed success callback
        // before the background IPN webhook finishes, allocate immediately on this request.
        if (
            ($order->status === 'pending' || ($order->status === 'paid' && ! $order->account_id))
            && ! empty($callbackParams['m2signature'])
            && in_array($callbackParams['resultCode'] ?? -1, ['0', 0, '00'], true)
            && WebhookController::isValidPay2sSignature($callbackParams)
        ) {
            $cbOrderInfo = trim((string) ($callbackParams['orderInfo'] ?? ''));
            $cbOrderId = trim((string) ($callbackParams['orderId'] ?? ''));
            $matchesThisOrder = ($cbOrderInfo !== '' && $cbOrderInfo === $order->tracking_code)
                || ($cbOrderId !== '' && ($cbOrderId === (string) $order->id || $cbOrderId === (string) $order->order_code));

            if ($matchesThisOrder) {
                $result = AccountAllocationService::allocateAccount($order);
                if ($result['success']) {
                    Log::info("PAY2S REDIRECT: Order {$order->tracking_code} → completed on redirect with account #{$result['account']->id}");
                } elseif ($order->status === 'pending') {
                    $order->update([
                        'status' => 'paid',
                        'paid_at' => $order->paid_at ?? now(),
                    ]);
                }

                $order = Order::with('account')->find($order->id) ?? $order;
            }
        }

        $timeRemaining = null;
        if ($order->expires_at) {
            $expiresTime = $order->expires_at->timestamp;
            $now = time();
            if ($expiresTime > $now) {
                $remain = $expiresTime - $now;
                $h = floor($remain / 3600);
                $m = floor(($remain % 3600) / 60);
                $s = $remain % 60;
                $timeRemaining = [
                    'expired' => false,
                    'text' => "{$h}h {$m}m {$s}s",
                    'timestamp' => $expiresTime,
                    'seconds' => $remain,
                ];
            } else {
                $timeRemaining = ['expired' => true, 'text' => 'Đã hết hạn'];
            }
        }

        // Rental period dates
        $rentalStart = $order->paid_at
            ? $order->paid_at->setTimezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y')
            : null;
        $rentalEnd = $order->expires_at
            ? $order->expires_at->setTimezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y')
            : null;

        return response()
            ->view('order-status', [
                'order' => $order,
                'packageName' => OrderHelper::displayPackageName($order->hours),
                'formattedAmount' => OrderHelper::formatMoney($order->amount),
                'timeRemaining' => $timeRemaining,
                'rentalStart' => $rentalStart,
                'rentalEnd' => $rentalEnd,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * AJAX endpoint: check if order has been paid.
     */
    public function checkPayment(string $code)
    {
        $order = Order::with('account')->where('tracking_code', $code)->first();

        if (! $order) {
            return response()
                ->json(['status' => 'not_found'], 404)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        if (in_array($order->status, ['paid', 'completed'], true)) {
            $data = [
                'status' => 'paid',
                'order_status' => $order->status,
                'has_account' => (bool) $order->account,
            ];

            if ($order->account) {
                $isExpired = $order->expires_at && $order->expires_at->isPast();
                $canShow = ! $order->account->is_available && ! $order->account->password_changed && ! $isExpired;

                if ($canShow) {
                    $data['username'] = $order->account->username;
                    $data['password'] = $order->account->password;
                } else {
                    $data['username'] = $order->account->username;
                    $data['expired'] = true;
                }
            }

            return response()
                ->json($data)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        return response()
            ->json(['status' => $order->status])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Normalize query parameters even if an upstream redirect appended a second '?' instead of '&'.
     */
    private function extractQueryAndPay2sParams(Request $request): array
    {
        $params = $request->query();
        $rawQuery = (string) $request->server('QUERY_STRING', '');

        if ($rawQuery !== '' && str_contains($rawQuery, '?')) {
            $normalized = str_replace('?', '&', $rawQuery);
            $parsed = [];
            parse_str($normalized, $parsed);
            if (is_array($parsed)) {
                $params = array_merge($params, $parsed);
            }
        }

        return $params;
    }
}
