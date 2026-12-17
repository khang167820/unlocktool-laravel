<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AdminController;
use App\Models\Account;
use App\Models\Order;
use App\Services\AccountAllocationService;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AccountCooldownReassignTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Schema::dropIfExists('password_rotation_jobs');
        Schema::dropIfExists('password_rotation_agents');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('prices');

        // Start WITHOUT cooldown_until to also verify self-healing + migration compatibility
        Schema::create('accounts', function (Blueprint $table): void {
            $table->id();
            $table->string('username', 100);
            $table->string('password', 100);
            $table->string('type', 40)->default('Unlocktool');
            $table->boolean('is_available')->default(true);
            $table->text('note')->nullable();
            $table->date('note_date')->nullable();
            $table->boolean('password_changed')->default(false);
            $table->boolean('needs_password_sync')->default(false);
            $table->string('new_password', 100)->nullable();
            $table->timestamp('password_synced_at')->nullable();
            $table->timestamp('rental_expires_at')->nullable();
            $table->string('rental_order_code', 64)->nullable();
            $table->date('expires_at')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('tracking_code', 64);
            $table->bigInteger('order_code')->nullable();
            $table->integer('hours')->default(6);
            $table->integer('amount')->default(10000);
            $table->string('status', 20)->default('pending');
            $table->unsignedBigInteger('account_id')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('customer_email')->nullable();
        });

        Schema::create('password_rotation_agents', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('token_hash', 64)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });

        Schema::create('password_rotation_jobs', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('account_id')->unique();
            $table->string('service_type', 40);
            $table->string('status', 20)->default('queued');
            $table->unsignedInteger('attempts')->default(0);
            $table->unsignedBigInteger('agent_id')->nullable();
            $table->timestamp('locked_until')->nullable();
            $table->string('last_message', 500)->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Account::flushSchemaCache();
    }

    protected function tearDown(): void
    {
        Account::flushSchemaCache();
        Schema::dropIfExists('password_rotation_jobs');
        Schema::dropIfExists('password_rotation_agents');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('accounts');
        parent::tearDown();
    }

    private function createAccount(string $username, array $overrides = []): Account
    {
        $id = DB::table('accounts')->insertGetId(array_merge([
            'username' => $username,
            'password' => 'Unlock111',
            'type' => 'Unlocktool',
            'is_available' => 1,
            'created_at' => now()->subDays(5),
        ], $overrides));

        return Account::findOrFail($id);
    }

    public function test_auto_migrates_cooldown_column_and_sorts_available_accounts_longest_rested_first(): void
    {
        $this->travelTo(Carbon::parse('2026-12-18 18:30:00'));
        $this->assertFalse(Schema::hasColumn('accounts', 'cooldown_until'));

        // Account #1 rested only 20 minutes (lower ID, should NOT come first)
        $recentAcc = $this->createAccount('unlock_recent_20m');
        DB::table('orders')->insert([
            'tracking_code' => 'DH_RECENT',
            'account_id' => $recentAcc->id,
            'hours' => 6,
            'amount' => 10000,
            'status' => 'expired',
            'created_at' => now()->subHours(7),
            'paid_at' => now()->subHours(7),
            'expires_at' => now()->subMinutes(20),
        ]);

        // Account #2 rested 9 hours (higher ID, MUST come first)
        $restedAcc = $this->createAccount('unlock_rested_9h');
        DB::table('orders')->insert([
            'tracking_code' => 'DH_RESTED',
            'account_id' => $restedAcc->id,
            'hours' => 6,
            'amount' => 10000,
            'status' => 'expired',
            'created_at' => now()->subHours(15),
            'paid_at' => now()->subHours(15),
            'expires_at' => now()->subHours(9),
        ]);

        $stuckAcc = $this->createAccount('unlock_stuck', ['is_available' => 0]);
        $orderId = DB::table('orders')->insertGetId([
            'tracking_code' => 'DH_ACTIVE',
            'account_id' => $stuckAcc->id,
            'hours' => 6,
            'amount' => 10000,
            'status' => 'completed',
            'created_at' => now()->subMinutes(10),
            'paid_at' => now()->subMinutes(10),
            'expires_at' => now()->addHours(5)->addMinutes(50),
        ]);

        // Visiting available-accounts auto-adds cooldown_until if not migrated yet
        $res = $this->withSession(['admin_logged_in' => true])
            ->getJson("/admin/orders/{$orderId}/available-accounts");

        $this->assertTrue(Schema::hasColumn('accounts', 'cooldown_until'));

        // Put a 3rd account into active cooldown and verify exclusion
        $coolingAcc = $this->createAccount('unlock_cooling', [
            'is_available' => 1,
            'cooldown_until' => now()->addMinutes(40),
        ]);

        $res = $this->withSession(['admin_logged_in' => true])
            ->getJson("/admin/orders/{$orderId}/available-accounts");

        $res->assertOk()
            ->assertJsonPath('has_old_account', true)
            ->assertJsonPath('current_username', 'unlock_stuck')
            ->assertJsonCount(2, 'accounts');

        $accounts = $res->json('accounts');
        $this->assertSame('unlock_rested_9h', $accounts[0]['username']);
        $this->assertTrue($accounts[0]['idle_safe']);
        $this->assertSame('unlock_recent_20m', $accounts[1]['username']);
        $this->assertFalse($accounts[1]['idle_safe']);
        $this->assertNotContains($coolingAcc->id, array_column($accounts, 'id'));
    }

    public function test_reassign_locks_old_account_with_exact_minute_cooldown_and_rotates_before_auto_unlock(): void
    {
        (require base_path('database/migrations/2026_12_18_000000_add_cooldown_until_to_accounts_table.php'))->up();
        Account::flushSchemaCache();

        $this->travelTo(Carbon::parse('2026-12-18 19:00:00'));

        $oldAcc = $this->createAccount('Maiquyen0525', [
            'password' => 'Unlock753',
            'is_available' => 0,
        ]);
        $newAcc = $this->createAccount('Maiquyen38', [
            'password' => 'Unlock589',
            'is_available' => 1,
        ]);

        $orderId = DB::table('orders')->insertGetId([
            'tracking_code' => 'DH1712168636',
            'account_id' => $oldAcc->id,
            'hours' => 6,
            'amount' => 10000,
            'status' => 'completed',
            'created_at' => now()->subMinutes(15),
            'paid_at' => now()->subMinutes(15),
            'expires_at' => now()->addHours(5)->addMinutes(45),
        ]);

        $res = $this->withSession(['admin_logged_in' => true])
            ->post("/admin/orders/{$orderId}/reassign-account", [
                'account_id' => $newAcc->id,
                'cooldown_hours' => 0,
                'cooldown_minutes' => 35,
                'require_password_rotation' => 1,
                'reset_rental_time' => 1,
            ]);

        $res->assertRedirect();
        $res->assertSessionHas('reassigned_credentials');

        $updatedOrder = Order::findOrFail($orderId);
        $this->assertSame($newAcc->id, (int) $updatedOrder->account_id);
        $this->assertSame('2026-12-19 01:00:00', Carbon::parse($updatedOrder->expires_at)->format('Y-m-d H:i:s'));

        // Customer order check API immediately shows new account's password
        $this->getJson('/api/check-payment/DH1712168636')
            ->assertOk()
            ->assertJson([
                'status' => 'paid',
                'username' => 'Maiquyen38',
                'password' => 'Unlock589',
            ]);

        $oldAccFresh = DB::table('accounts')->where('id', $oldAcc->id)->first();
        $this->assertSame(0, (int) $oldAccFresh->is_available);
        $this->assertNull($oldAccFresh->note);
        $this->assertSame(1, (int) $oldAccFresh->needs_password_sync);
        $this->assertSame(0, (int) $oldAccFresh->password_changed);
        $this->assertNotEmpty($oldAccFresh->new_password);
        $this->assertSame('2026-12-18 19:35:00', Carbon::parse($oldAccFresh->cooldown_until)->format('Y-m-d H:i:s'));

        // Admin views render 200 and show cooldown badges
        $this->assertSame(1, AdminController::getPasswordRotationCount());
        $this->withSession(['admin_logged_in' => true])
            ->get('/admin/password-rotation')
            ->assertOk()
            ->assertSee('Maiquyen0525')
            ->assertSee('19:35');

        $this->withSession(['admin_logged_in' => true])
            ->get('/admin/accounts')
            ->assertOk()
            ->assertSee('Kẹt PC')
            ->assertSee('19:35');

        $this->withSession(['admin_logged_in' => true])
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee('DH1712168636');

        // Rotate password 30 minutes BEFORE cooldown ends
        $this->travelTo(Carbon::parse('2026-12-18 19:05:00'));
        $rotatedPassword = $oldAccFresh->new_password;

        $this->withSession(['admin_logged_in' => true])
            ->postJson("/admin/password-rotation/{$oldAcc->id}/mark-synced")
            ->assertOk()
            ->assertJson([
                'success' => true,
                'released' => false,
                'still_cooldown' => true,
                'cooldown_until' => '19:35',
            ]);

        $afterSync = DB::table('accounts')->where('id', $oldAcc->id)->first();
        $this->assertSame($rotatedPassword, $afterSync->password);
        $this->assertSame(1, (int) $afterSync->password_changed);
        $this->assertSame(0, (int) $afterSync->is_available);
        $this->assertSame(0, AdminController::getPasswordRotationCount());

        // 1 minute before cooldown ends -> still locked
        $this->travelTo(Carbon::parse('2026-12-18 19:34:00'));
        AccountAllocationService::reclaimExpiredAccounts();
        $this->assertSame(0, (int) DB::table('accounts')->where('id', $oldAcc->id)->value('is_available'));

        // Exact minute cooldown ends -> automatically flips to Chờ thuê with password_changed reset to 0!
        $this->travelTo(Carbon::parse('2026-12-18 19:35:00'));
        AccountAllocationService::reclaimExpiredAccounts();
        $unlocked = DB::table('accounts')->where('id', $oldAcc->id)->first();
        $this->assertSame(1, (int) $unlocked->is_available);
        $this->assertSame(0, (int) $unlocked->password_changed);
        $this->assertNull($unlocked->cooldown_until);
    }

    public function test_windows_rotation_agent_and_lazy_rotation_handle_cooldown_safely(): void
    {
        (require base_path('database/migrations/2026_12_18_000000_add_cooldown_until_to_accounts_table.php'))->up();
        Account::flushSchemaCache();

        $this->travelTo(Carbon::parse('2026-12-18 20:00:00'));

        $agentAcc = $this->createAccount('MaiquyenAgent', [
            'password' => 'Unlock100',
            'new_password' => 'Unlock999',
            'is_available' => 0,
            'password_changed' => 0,
            'needs_password_sync' => 1,
            'cooldown_until' => now()->addMinutes(40),
        ]);

        $lazyAcc = $this->createAccount('MaiquyenLazy', [
            'password' => 'UnlockOld',
            'new_password' => 'UnlockLazyNew',
            'is_available' => 0,
            'password_changed' => 0,
            'needs_password_sync' => 1,
            'cooldown_until' => now()->addMinutes(20),
        ]);

        $rawToken = str_repeat('b', 64);
        DB::table('password_rotation_agents')->insert([
            'name' => 'UnlockTool Agent',
            'token_hash' => hash('sha256', $rawToken),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession(['admin_logged_in' => true])
            ->post('/admin/password-rotation/agent/queue', [
                'account_ids' => [$agentAcc->id],
            ])
            ->assertRedirect();

        $pollRes = $this->withHeader('Authorization', 'Bearer ' . $rawToken)
            ->postJson('/api/password-rotation-agent/poll');
        $pollRes->assertOk()
            ->assertJsonPath('job.username', 'MaiquyenAgent');

        $jobId = $pollRes->json('job.id');
        $this->withHeader('Authorization', 'Bearer ' . $rawToken)
            ->postJson("/api/password-rotation-agent/jobs/{$jobId}/report", ['status' => 'success'])
            ->assertOk();

        // Agent rotated password, kept locked during 40m cooldown
        $afterAgent = DB::table('accounts')->where('id', $agentAcc->id)->first();
        $this->assertSame('Unlock999', $afterAgent->password);
        $this->assertSame(1, (int) $afterAgent->password_changed);
        $this->assertSame(0, (int) $afterAgent->is_available);

        // At 20:25, lazyAcc's 20m cooldown passed WITHOUT password rotation -> MUST stay locked!
        $this->travelTo(Carbon::parse('2026-12-18 20:25:00'));
        AccountAllocationService::reclaimExpiredAccounts();
        $this->assertSame(0, (int) DB::table('accounts')->where('id', $lazyAcc->id)->value('is_available'));
        $this->assertSame(0, (int) DB::table('accounts')->where('id', $agentAcc->id)->value('is_available'));

        // At 20:40, agentAcc's 40m cooldown passes -> allocateAccount auto-releases and allocates agentAcc immediately!
        $this->travelTo(Carbon::parse('2026-12-18 20:40:00'));
        $newOrderId = DB::table('orders')->insertGetId([
            'tracking_code' => 'DH_NEW_RENTAL',
            'hours' => 6,
            'amount' => 10000,
            'status' => 'paid',
            'created_at' => now(),
            'paid_at' => now(),
        ]);
        $alloc = AccountAllocationService::allocateAccount(Order::findOrFail($newOrderId));
        $this->assertTrue($alloc['success']);
        $this->assertSame($agentAcc->id, $alloc['account']->id);

        // When admin finally rotates lazyAcc at 20:45, it releases immediately
        $this->travelTo(Carbon::parse('2026-12-18 20:45:00'));
        $this->withSession(['admin_logged_in' => true])
            ->postJson("/admin/password-rotation/{$lazyAcc->id}/mark-synced")
            ->assertOk()
            ->assertJson(['success' => true, 'released' => true, 'still_cooldown' => false]);

        $this->assertSame(1, (int) DB::table('accounts')->where('id', $lazyAcc->id)->value('is_available'));
    }

    public function test_direct_cooldown_update_and_clear_on_admin_accounts_update_route(): void
    {
        (require base_path('database/migrations/2026_12_18_000000_add_cooldown_until_to_accounts_table.php'))->up();
        Account::flushSchemaCache();

        $this->travelTo(Carbon::parse('2026-12-18 22:00:00'));

        $acc = $this->createAccount('MaiquyenDirect', [
            'is_available' => 1,
            'password_changed' => 1,
        ]);

        $this->withSession(['admin_logged_in' => true])
            ->postJson("/admin/accounts/{$acc->id}/update", [
                'cooldown_minutes_total' => 45,
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $locked = DB::table('accounts')->where('id', $acc->id)->first();
        $this->assertSame(0, (int) $locked->is_available);
        $this->assertSame('2026-12-18 22:45:00', Carbon::parse($locked->cooldown_until)->format('Y-m-d H:i:s'));

        $this->withSession(['admin_logged_in' => true])
            ->postJson("/admin/accounts/{$acc->id}/update", [
                'clear_cooldown' => true,
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $cleared = DB::table('accounts')->where('id', $acc->id)->first();
        $this->assertNull($cleared->cooldown_until);
        $this->assertSame(1, (int) $cleared->is_available);
        $this->assertSame(0, (int) $cleared->password_changed);
    }
}
