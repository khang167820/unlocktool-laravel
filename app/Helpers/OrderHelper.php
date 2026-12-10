<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class OrderHelper
{
    /**
     * Mask a string, showing only the first N characters.
     */
    public static function mask(string $str, int $visible = 1): string
    {
        $len = strlen($str);
        if ($len <= $visible) return str_repeat('*', $len);
        return substr($str, 0, $visible) . str_repeat('*', $len - $visible);
    }

    /**
     * Convert hours to readable package name.
     */
    public static function displayPackageName(int $hours): string
    {
        return match ($hours) {
            24  => '1 ngày',
            48  => '2 ngày',
            72  => '3 ngày',
            168 => '7 ngày',
            360 => '14 ngày',
            720 => '30 ngày',
            default => $hours . ' giờ'
        };
    }

    /**
     * Format money in Vietnamese style.
     */
    public static function formatMoney(int $amount): string
    {
        return number_format($amount, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Get client IP address.
     */
    public static function getClientIP(): string
    {
        return request()->header('X-Forwarded-For')
            ?? request()->header('X-Real-IP')
            ?? request()->ip();
    }

    /**
     * Generate unique tracking code: DH + ddmm + 6 random digits.
     */
    public static function generateTrackingCode(): string
    {
        return 'DH' . date('dm') . random_int(100000, 999999);
    }

    /**
     * Generate VietQR URL for payment.
     */
    public static function generateQRUrl(int $amount, string $trackingCode, ?string $bankCode = null): string
    {
        $bank = self::getBankInfo($bankCode);
        $params = [
            'amount' => $amount,
            'addInfo' => $trackingCode,
            'accountName' => $bank['owner'],
        ];

        return 'https://img.vietqr.io/image/'
            . $bank['bin'] . '-' . $bank['account']
            . '-compact.png?' . http_build_query($params);
    }

    /**
     * Get the configured default bank code.
     */
    public static function getDefaultBankCode(): string
    {
        $configuredDefault = strtoupper(trim((string) config('payment-banks.default', 'MBB')));

        try {
            $storedDefault = DB::table('settings')
                ->where('key', 'payment_bank_default')
                ->value('value');

            if (is_string($storedDefault) && trim($storedDefault) !== '') {
                return strtoupper(trim($storedDefault));
            }
        } catch (\Throwable) {
            // Keep config default when settings table is unavailable (install/tests/DB outage).
        }

        return $configuredDefault;
    }

    /**
     * Bank information for payments.
     */
    public static function getBankInfo(?string $bankCode = null): array
    {
        $banks = self::getAvailableBanks();
        if ($banks === []) {
            throw new \RuntimeException('No payment bank account is enabled.');
        }

        $requestedCode = strtoupper(trim((string) $bankCode));
        $defaultCode = self::getDefaultBankCode();

        return $banks[$requestedCode]
            ?? $banks[$defaultCode]
            ?? reset($banks);
    }

    /**
     * Return enabled Pay2S-linked receiving accounts keyed by bank code.
     */
    public static function getAvailableBanks(): array
    {
        $accounts = config('payment-banks.accounts', []);
        if ($accounts === []) {
            return [];
        }

        $settingValues = [];

        try {
            $keys = [];
            foreach (array_keys($accounts) as $code) {
                $lower = strtolower((string) $code);
                $keys[] = "payment_bank_{$lower}_enabled";
                $keys[] = "payment_bank_{$lower}_account";
                $keys[] = "payment_bank_{$lower}_owner";
            }

            $settingValues = DB::table('settings')
                ->whereIn('key', $keys)
                ->pluck('value', 'key')
                ->all();
        } catch (\Throwable) {
            // Keep the environment/config defaults when settings table is unavailable.
        }

        return collect($accounts)
            ->mapWithKeys(function (array $bank, string $code) use ($settingValues): array {
                $normalizedCode = strtoupper($code);
                $lower = strtolower($code);

                $enabledKey = "payment_bank_{$lower}_enabled";
                $accountKey = "payment_bank_{$lower}_account";
                $ownerKey = "payment_bank_{$lower}_owner";

                $bank['enabled'] = array_key_exists($enabledKey, $settingValues)
                    ? filter_var($settingValues[$enabledKey], FILTER_VALIDATE_BOOL)
                    : (bool) ($bank['enabled'] ?? false);

                if (isset($settingValues[$accountKey]) && trim((string) $settingValues[$accountKey]) !== '') {
                    $bank['account'] = trim((string) $settingValues[$accountKey]);
                }

                if (isset($settingValues[$ownerKey]) && trim((string) $settingValues[$ownerKey]) !== '') {
                    $bank['owner'] = strtoupper(trim((string) $settingValues[$ownerKey]));
                }

                $bank['bank_code'] = strtoupper((string) ($bank['bank_code'] ?? $normalizedCode));
                $bank['pay2s_bank_id'] = strtolower((string) ($bank['pay2s_bank_id'] ?? $bank['bank_code']));

                return [$normalizedCode => $bank];
            })
            ->filter(fn (array $bank): bool => (bool) ($bank['enabled'] ?? false)
                && filled($bank['bin'] ?? null)
                && filled($bank['account'] ?? null)
                && filled($bank['owner'] ?? null))
            ->all();
    }
}
