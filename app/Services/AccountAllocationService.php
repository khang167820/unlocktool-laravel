<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AccountAllocationService
{
    /**
     * Allocate an available account to a paid order.
     *
     * @param Order $order The order to allocate account for
     * @return array{success: bool, account: ?Account, error: ?string}
     */
    public static function allocateAccount(Order $order, int $retryCount = 0): array
    {
        static::releaseExpiredCooldowns();

        try {
            $orderedCandidateIds = static::getOrderedAvailableCandidateIds();

            DB::beginTransaction();

            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->first();
            if (! $lockedOrder) {
                DB::rollBack();

                return [
                    'success' => false,
                    'account' => null,
                    'error' => 'Không tìm thấy đơn hàng.',
                ];
            }

            // Idempotent guard: if webhook and signed redirect arrive simultaneously, return existing allocation
            if (in_array($lockedOrder->status, ['paid', 'completed'], true) && ! empty($lockedOrder->account_id)) {
                $existingAccount = Account::find($lockedOrder->account_id);
                if ($existingAccount) {
                    DB::commit();
                    $order->fill($lockedOrder->only(['account_id', 'status', 'paid_at', 'expires_at']));

                    return [
                        'success' => true,
                        'account' => $existingAccount,
                        'error' => null,
                    ];
                }
            }

            if ($orderedCandidateIds === []) {
                $orderedCandidateIds = Account::available()->orderBy('accounts.id', 'asc')->pluck('accounts.id')->all();
            }

            $account = null;
            foreach ($orderedCandidateIds as $candidateId) {
                $candidate = Account::available()
                    ->where('accounts.id', $candidateId)
                    ->lockForUpdate()
                    ->first();

                if (! $candidate) {
                    continue;
                }

                // Safety: double-check no active rental exists for this account
                $hasActiveRental = Order::where('account_id', $candidate->id)
                    ->whereIn('status', ['paid', 'completed'])
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '>', now())
                    ->exists();

                if ($hasActiveRental) {
                    $candidate->update(['is_available' => false]);
                    Log::warning("Account #{$candidate->id} has active rental but was marked available. Fixed.");
                    continue;
                }

                $account = $candidate;
                break;
            }

            if (! $account) {
                DB::rollBack();
                Log::warning("No available account for order: {$lockedOrder->tracking_code}");

                return [
                    'success' => false,
                    'account' => null,
                    'error' => 'Không còn tài khoản trống. Vui lòng liên hệ admin.',
                ];
            }

            // Calculate expiry time
            $hours = $lockedOrder->hours ?? $order->hours ?? 0;
            $expiresAt = $hours > 0 ? now()->addHours($hours) : null;
            $paidAt = $lockedOrder->paid_at ?? now();

            // Mark account as rented — reset password_changed so customer sees password normally
            $accountUpdates = [
                'is_available' => false,
                'password_changed' => 0,
                'rental_expires_at' => $expiresAt,
                'rental_order_code' => $lockedOrder->tracking_code,
            ];
            if (Account::supportsCooldown()) {
                $accountUpdates['cooldown_until'] = null;
            }
            $account->update($accountUpdates);

            // Update order with account info → completed
            $lockedOrder->update([
                'account_id' => $account->id,
                'status' => 'completed',
                'paid_at' => $paidAt,
                'expires_at' => $expiresAt,
            ]);

            $order->account_id = $account->id;
            $order->status = 'completed';
            $order->paid_at = $paidAt;
            $order->expires_at = $expiresAt;

            DB::commit();

            Log::info("Account allocated: #{$account->id} ({$account->username}) → Order: {$lockedOrder->tracking_code}");

            // Defer external HTTP/SMTP calls until after response is flushed to Pay2S/browser
            $sendNotifications = static function () use ($lockedOrder, $account): void {
                try {
                    TelegramService::notifyAccountAllocated($lockedOrder, $account);
                } catch (\Throwable $e) {
                    Log::error("Telegram failed for order {$lockedOrder->tracking_code}: " . $e->getMessage());
                }

                if (! empty($lockedOrder->customer_email)) {
                    try {
                        \Illuminate\Support\Facades\Mail::to($lockedOrder->customer_email)
                            ->send(new \App\Mail\OrderCompleted($lockedOrder));
                        Log::info("Email sent to {$lockedOrder->customer_email} for order {$lockedOrder->tracking_code}");
                    } catch (\Throwable $e) {
                        Log::error("Email failed for order {$lockedOrder->tracking_code}: " . $e->getMessage());
                    }
                }
            };

            if (app()->runningInConsole() || app()->runningUnitTests()) {
                $sendNotifications();
            } else {
                app()->terminating($sendNotifications);
            }

            return [
                'success' => true,
                'account' => $account,
                'error' => null,
            ];

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Account allocation failed for order {$order->tracking_code}: " . $e->getMessage());

            return [
                'success' => false,
                'account' => null,
                'error' => 'Lỗi hệ thống khi cấp tài khoản: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Return available account IDs ordered by longest idle time first without scanning the entire orders table.
     *
     * @return array<int, int>
     */
    public static function getOrderedAvailableCandidateIds(): array
    {
        $select = ['accounts.id'];
        $hasCreatedAt = false;
        try {
            $candidates = DB::table('accounts')
                ->where('accounts.is_available', 1)
                ->where(function ($q) {
                    $q->whereNull('accounts.note')->orWhere('accounts.note', '');
                });
            Account::applyCooldownFilter($candidates, 'accounts.cooldown_until');
            $rows = $candidates->get();
        } catch (\Throwable $e) {
            return [];
        }

        if ($rows->isEmpty()) {
            return [];
        }

        $candidateIds = $rows->pluck('id')->map(fn ($id) => (int) $id)->all();
        $maxOrderId = (int) (DB::table('orders')->max('id') ?? 0);
        $minOrderId = max(0, $maxOrderId - 5000);

        $lastExpiresMap = DB::table('orders')
            ->where('id', '>=', $minOrderId)
            ->whereIn('account_id', $candidateIds)
            ->whereIn('status', ['paid', 'completed', 'expired'])
            ->whereNotNull('expires_at')
            ->groupBy('account_id')
            ->pluck(DB::raw('MAX(expires_at)'), 'account_id')
            ->all();

        return $rows
            ->sort(function ($a, $b) use ($lastExpiresMap): int {
                $aTimeRaw = $lastExpiresMap[$a->id] ?? ($a->created_at ?? null);
                $bTimeRaw = $lastExpiresMap[$b->id] ?? ($b->created_at ?? null);

                $aTs = $aTimeRaw ? Carbon::parse($aTimeRaw)->getTimestamp() : 0;
                $bTs = $bTimeRaw ? Carbon::parse($bTimeRaw)->getTimestamp() : 0;

                if ($aTs !== $bTs) {
                    return $aTs <=> $bTs;
                }

                return ((int) $a->id) <=> ((int) $b->id);
            })
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    /**
     * Release accounts whose PC cooldown timer has passed (only if password was already rotated).
     */
    public static function releaseExpiredCooldowns(): int
    {
        if (! Account::supportsCooldown()) {
            return 0;
        }

        $released = 0;

        try {
            $cooldownExpiredIds = DB::table('accounts')
                ->where('is_available', 0)
                ->whereNotNull('cooldown_until')
                ->where('cooldown_until', '<=', now())
                ->where(function ($q) {
                    $q->whereNull('note')->orWhere('note', '');
                })
                ->pluck('id');

            foreach ($cooldownExpiredIds as $accId) {
                try {
                    DB::beginTransaction();

                    $account = DB::table('accounts')
                        ->where('id', $accId)
                        ->lockForUpdate()
                        ->first();

                    if (! $account || $account->is_available || empty($account->cooldown_until)) {
                        DB::commit();
                        continue;
                    }

                    if (Carbon::parse($account->cooldown_until)->isFuture()) {
                        DB::commit();
                        continue;
                    }

                    if (! empty($account->note)) {
                        DB::commit();
                        continue;
                    }

                    $hasActiveOrder = DB::table('orders')
                        ->where('account_id', $account->id)
                        ->whereIn('status', ['paid', 'completed'])
                        ->whereNotNull('expires_at')
                        ->where('expires_at', '>', now())
                        ->exists();

                    if ($hasActiveOrder) {
                        DB::table('accounts')->where('id', $account->id)->update([
                            'cooldown_until' => null,
                        ]);
                        DB::commit();
                        continue;
                    }

                    $passwordAlreadyRotated = (int) ($account->password_changed ?? 0) === 1
                        || ((int) ($account->needs_password_sync ?? 0) === 0 && ! empty($account->password_synced_at));

                    if ($passwordAlreadyRotated) {
                        DB::table('accounts')->where('id', $account->id)->update([
                            'is_available' => 1,
                            'password_changed' => 0,
                            'cooldown_until' => null,
                            'rental_expires_at' => null,
                            'rental_order_code' => null,
                        ]);
                        $released++;
                        Log::info("PC cooldown expired for account #{$account->id} ({$account->username}) — password rotated → available now.");
                    } else {
                        $newPass = ! empty($account->new_password) ? $account->new_password : ('Unlock' . random_int(100, 999));
                        DB::table('accounts')->where('id', $account->id)->update([
                            'is_available' => 0,
                            'cooldown_until' => null,
                            'needs_password_sync' => 1,
                            'new_password' => $newPass,
                            'password_changed' => 0,
                        ]);
                        Log::info("PC cooldown expired for account #{$account->id} ({$account->username}) — waiting password rotation.");
                    }

                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error("Failed releasing cooldown for account #{$accId}: " . $e->getMessage());
                }
            }
        } catch (\Exception $e) {
            Log::error('Release expired cooldowns error: ' . $e->getMessage());
        }

        return $released;
    }

    /**
     * Reclaim expired accounts.
     * Call this from a scheduled command or cron.
     *
     * @return int Number of accounts reclaimed
     */
    public static function reclaimExpiredAccounts(): int
    {
        $count = 0;

        try {
            $rentingAccounts = Account::where('is_available', false)->get();

            foreach ($rentingAccounts as $account) {
                try {
                    // Skip if account has ANY active (non-expired) order
                    $hasActiveOrder = Order::where('account_id', $account->id)
                        ->whereIn('status', ['paid', 'completed'])
                        ->whereNotNull('expires_at')
                        ->where('expires_at', '>', now())
                        ->exists();

                    if ($hasActiveOrder) {
                        continue;
                    }

                    // Check at least one expired active-status order exists
                    $hasExpiredOrder = Order::where('account_id', $account->id)
                        ->whereIn('status', ['paid', 'completed'])
                        ->whereNotNull('expires_at')
                        ->where('expires_at', '<', now())
                        ->exists();

                    if (! $hasExpiredOrder) {
                        continue;
                    }

                    DB::beginTransaction();

                    $account = Account::where('id', $account->id)
                        ->lockForUpdate()
                        ->first();

                    if ($account && ! $account->is_available) {
                        if (empty($account->note)) {
                            Order::where('account_id', $account->id)
                                ->whereIn('status', ['paid', 'completed'])
                                ->whereNotNull('expires_at')
                                ->where('expires_at', '<', now())
                                ->update(['status' => 'expired']);

                            $alreadySynced = $account->password_changed
                                || (! $account->needs_password_sync
                                    && $account->password_synced_at
                                    && $account->password_synced_at->gt(now()->subHours(24)));

                            $hasActiveCooldown = Account::supportsCooldown()
                                && ! empty($account->cooldown_until)
                                && Carbon::parse($account->cooldown_until)->isFuture();

                            if ($alreadySynced && ! $hasActiveCooldown) {
                                $releaseData = [
                                    'is_available' => true,
                                    'password_changed' => 0,
                                    'rental_expires_at' => null,
                                    'rental_order_code' => null,
                                ];
                                if (Account::supportsCooldown()) {
                                    $releaseData['cooldown_until'] = null;
                                }
                                $account->update($releaseData);
                                $count++;
                                Log::info("Account #{$account->id} ({$account->username}) released (password already synced)");
                            } elseif ($alreadySynced && $hasActiveCooldown) {
                                $account->update([
                                    'rental_expires_at' => null,
                                    'rental_order_code' => null,
                                ]);
                                $count++;
                                Log::info("Account #{$account->id} ({$account->username}) expired, waiting PC cooldown until {$account->cooldown_until}");
                            } else {
                                $newPass = $account->new_password ?: ('Unlock' . random_int(100, 999));
                                try {
                                    $account->update([
                                        'is_available' => false,
                                        'rental_expires_at' => null,
                                        'rental_order_code' => null,
                                        'needs_password_sync' => 1,
                                        'new_password' => $newPass,
                                        'password_changed' => 0,
                                    ]);
                                } catch (\Exception $e) {
                                    $account->update([
                                        'is_available' => false,
                                        'rental_expires_at' => null,
                                        'rental_order_code' => null,
                                        'password_changed' => 0,
                                    ]);
                                }
                                $count++;
                                Log::info("Account #{$account->id} ({$account->username}) expired, waiting for password sync");
                            }
                        } else {
                            Log::info("Skipped reclaim for account #{$account->id}: has note");
                        }
                    }

                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error("Failed to reclaim account #{$account->id}: " . $e->getMessage());
                }
            }

            $count += static::releaseExpiredCooldowns();

        } catch (\Exception $e) {
            Log::error('Reclaim expired accounts error: ' . $e->getMessage());
        }

        return $count;
    }

    /**
     * Get account statistics.
     */
    public static function getStats(): array
    {
        $availableQuery = Account::where('is_available', true);
        Account::applyCooldownFilter($availableQuery, 'cooldown_until');

        return [
            'total' => Account::count(),
            'available' => $availableQuery->count(),
            'renting' => Account::where('is_available', false)->count(),
        ];
    }
}
