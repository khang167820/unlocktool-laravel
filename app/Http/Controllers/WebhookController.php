<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\AccountAllocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    /**
     * Handle Pay2S webhook (IPN) callback.
     */
    public function handlePay2s(Request $request)
    {
        Log::channel('single')->info('PAY2S WEBHOOK RECEIVED', [
            'body' => $request->all(),
        ]);

        $data = $request->all();

        // === 1. Verify Signature ===
        if (! self::isValidPay2sSignature($data)) {
            Log::warning('PAY2S: Invalid signature');
            return response()->json(['resultCode' => 99, 'message' => 'Invalid signature']);
        }

        $resultCode = $data['resultCode'] ?? -1;
        $orderId = $data['orderId'] ?? null;
        $orderInfo = trim((string) ($data['orderInfo'] ?? ''));
        $amount = $data['amount'] ?? 0;

        // === 2. Check result code ===
        if (! in_array($resultCode, ['0', 0, '00'], true)) {
            Log::info("PAY2S: Non-success resultCode={$resultCode}");
            return response()->json(['resultCode' => 0, 'message' => 'Acknowledged']);
        }

        // === 3. Find order using indexed columns first (tracking_code UNIQUE / id PK) ===
        $existing = null;
        if ($orderInfo !== '') {
            $existing = Order::where('tracking_code', $orderInfo)->first();
        }
        if (! $existing && $orderId !== null && $orderId !== '' && ctype_digit((string) $orderId)) {
            $existing = Order::find((int) $orderId)
                ?? Order::where('status', 'pending')->where('order_code', (int) $orderId)->first();
        }

        if (! $existing) {
            Log::error("PAY2S: Order not found - orderId={$orderId}, orderInfo={$orderInfo}");
            return response()->json(['resultCode' => 0, 'message' => 'Order not found']);
        }

        if (in_array($existing->status, ['paid', 'completed'], true) && $existing->account_id) {
            Log::info("PAY2S: Order already processed - orderId={$orderId}");
            return response()->json(['resultCode' => 0, 'message' => 'Already processed']);
        }

        if ($existing->status !== 'pending' && ! ($existing->status === 'paid' && ! $existing->account_id)) {
            Log::info("PAY2S: Order {$existing->tracking_code} in non-allocatable status={$existing->status}");
            return response()->json(['resultCode' => 0, 'message' => 'Already processed']);
        }

        $order = $existing;

        // === 4. Verify amount ===
        if ((int) $amount !== (int) $order->amount) {
            Log::warning("PAY2S: Amount mismatch - expected={$order->amount}, received={$amount}");
        }

        // === 5. Allocate account ===
        $result = AccountAllocationService::allocateAccount($order);

        if ($result['success']) {
            Log::info("PAY2S: Order {$order->tracking_code} → completed with account #{$result['account']->id}");
        } else {
            // No account available → mark paid, admin assigns manually
            $order->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
            Log::warning("PAY2S: Order {$order->tracking_code} paid but allocation failed: " . ($result['error'] ?? 'unknown'));
        }

        return response()->json(['resultCode' => 0, 'message' => 'Successful']);
    }

    /**
     * Verify Pay2S webhook / redirect signature (HMAC SHA256).
     */
    public static function isValidPay2sSignature(array $data): bool
    {
        $accessKey = (string) config('services.pay2s.access_key');
        $secretKey = (string) config('services.pay2s.secret_key');
        $providedSig = (string) ($data['m2signature'] ?? '');

        if ($secretKey === '' || $providedSig === '') {
            return false;
        }

        $fields = [
            'accessKey' => $accessKey,
            'amount' => $data['amount'] ?? '',
            'extraData' => $data['extraData'] ?? '',
            'message' => $data['message'] ?? '',
            'orderId' => $data['orderId'] ?? '',
            'orderInfo' => $data['orderInfo'] ?? '',
            'orderType' => $data['orderType'] ?? '',
            'partnerCode' => $data['partnerCode'] ?? '',
            'payType' => $data['payType'] ?? '',
            'requestId' => $data['requestId'] ?? '',
            'responseTime' => $data['responseTime'] ?? '',
            'resultCode' => $data['resultCode'] ?? '',
            'transId' => $data['transId'] ?? '',
        ];

        $rawHash = collect($fields)
            ->map(fn ($value, $key) => "{$key}={$value}")
            ->implode('&');

        $signature = hash_hmac('sha256', $rawHash, $secretKey);

        return hash_equals($signature, $providedSig);
    }
}
