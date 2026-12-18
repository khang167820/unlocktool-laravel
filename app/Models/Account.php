<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Account extends Model
{
    public $timestamps = false;

    protected $table = 'accounts';

    protected static ?bool $hasCooldownColumn = null;

    protected $fillable = [
        'username', 'password', 'type', 'is_available',
        'note', 'note_date', 'password_changed',
        'needs_password_sync', 'new_password', 'password_synced_at',
        'rental_expires_at', 'rental_order_code', 'expires_at',
        'cooldown_until',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'password_changed' => 'boolean',
        'needs_password_sync' => 'boolean',
        'rental_expires_at' => 'datetime',
        'password_synced_at' => 'datetime',
        'cooldown_until' => 'datetime',
        'expires_at' => 'date',
    ];

    protected static function cooldownFlagPath(): string
    {
        return storage_path('framework/cache/has_cooldown_until.flag');
    }

    public static function supportsCooldown(): bool
    {
        if (static::$hasCooldownColumn === null) {
            if (! app()->runningUnitTests() && is_file(static::cooldownFlagPath())) {
                static::$hasCooldownColumn = true;

                return true;
            }

            try {
                static::$hasCooldownColumn = Schema::hasTable('accounts')
                    && Schema::hasColumn('accounts', 'cooldown_until');

                if (static::$hasCooldownColumn && ! app()->runningUnitTests()) {
                    @file_put_contents(static::cooldownFlagPath(), '1');
                }
            } catch (\Throwable $e) {
                static::$hasCooldownColumn = false;
            }
        }

        return static::$hasCooldownColumn;
    }

    public static function ensureCooldownColumn(): bool
    {
        if (static::supportsCooldown()) {
            return true;
        }

        try {
            if (Schema::hasTable('accounts') && ! Schema::hasColumn('accounts', 'cooldown_until')) {
                Schema::table('accounts', function (Blueprint $table): void {
                    $table->dateTime('cooldown_until')->nullable()->index();
                });
            }
            static::flushSchemaCache();
        } catch (\Throwable $e) {
            // Ignore on read-only connections
        }

        $supported = static::supportsCooldown();
        if ($supported && ! app()->runningUnitTests()) {
            @file_put_contents(static::cooldownFlagPath(), '1');
        }

        return $supported;
    }

    public static function flushSchemaCache(): void
    {
        static::$hasCooldownColumn = null;
        if (app()->runningUnitTests() && is_file(static::cooldownFlagPath())) {
            @unlink(static::cooldownFlagPath());
        }
    }

    public static function applyCooldownFilter($query, string $column = 'cooldown_until')
    {
        if (static::supportsCooldown()) {
            $query->where(function ($q) use ($column) {
                $q->whereNull($column)->orWhere($column, '<=', now());
            });
        }

        return $query;
    }

    // === Scopes ===

    public function scopeAvailable($query)
    {
        $query->where('accounts.is_available', 1)
            ->where(function ($q) {
                $q->whereNull('accounts.note')->orWhere('accounts.note', '');
            });

        return static::applyCooldownFilter($query, 'accounts.cooldown_until');
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // === Relationships ===

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the currently active rental order for this account.
     */
    public function activeRental()
    {
        return $this->hasOne(Order::class)
            ->whereIn('status', ['paid', 'completed'])
            ->whereNotNull('expires_at')
            ->where('expires_at', '>', now())
            ->latest('paid_at');
    }
}
