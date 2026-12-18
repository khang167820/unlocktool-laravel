<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Order;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Pay2sAutoDeliveryFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Http::fake();

        config([
            'services.pay2s.access_key' => 'test_access_key',
            'services.pay2s.secret_key' => 'test_secret_key',
            'services.pay2s.partner_code' => 'PAY2STEST',
            'services.pay2s.merchant_name' => 'UnlockTool Test',
        ]);

        Schema::dropIfExists('orders');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('prices');
        Schema::dropIfExists('seo_redirects');

        Schema::create('prices', function (Blueprint $table): void {
            $table->id();
            $table->integer('hours')->default(6);
            $table->integer('price')->default(10000);
            $table->integer('night_price')->nullable();
        });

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
            $table->dateTime('cooldown_until')->nullable()->index();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('tracking_code', 64)->unique();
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

        Account::flushSchemaCache();
    }

    protected function tearDown(): void
    {
        Account::flushSchemaCache();
        Schema::dropIfExists('orders');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('prices');
        parent::tearDown();
    }

    private function signPay2sPayload(array $data): array
    {
        $fields = [
            'accessKey' => config('services.pay2s.access_key'),
            'amount' => $data['amount'] ?? '',
            'extraData' => $data['extraData'] ?? '',
            'message' => $data['message'] ?? 'Success',
            'orderId' => $data['orderId'] ?? '',
            'orderInfo' => $data['orderInfo'] ?? '',
            'orderType' => $data['orderType'] ?? 'pay2s',
            'partnerCode' => $data['partnerCode'] ?? 'PAY2STEST',
            'payType' => $data['payType'] ?? 'qr',
            'requestId' => $data['requestId'] ?? '1700000000',
            'responseTime' => $data['responseTime'] ?? '1700000005',
            'resultCode' => $data['resultCode'] ?? '0',
            'transId' => $data['transId'] ?? '987654321',
        ];

        $rawHash = collect($fields)
            ->map(fn ($value, $key) => "{$key}={$value}")
            ->implode('&');

        $data = array_merge($fields, $data);
        unset($data['accessKey']);
        $data['m2signature'] = hash_hmac('sha256', $rawHash, (string) config('services.pay2s.secret_key'));

        return $data;
    }

    public function test_pay2s_webhook_allocates_account_and_uncached_polling_returns_credentials(): void
    {
        $accId = DB::table('accounts')->insertGetId([
            'username' => 'Maiquyen88',
            'password' => 'Unlock888',
            'type' => 'Unlocktool',
            'is_available' => 1,
            'created_at' => now()->subDays(3),
        ]);

        $orderId = DB::table('orders')->insertGetId([
            'tracking_code' => 'DH1812999001',
            'order_code' => 1,
            'hours' => 6,
            'amount' => 10000,
            'status' => 'pending',
            'created_at' => now(),
        ]);

        $payload = $this->signPay2sPayload([
            'orderId' => (string) $orderId,
            'orderInfo' => 'DH1812999001',
            'amount' => '10000',
            'resultCode' => '0',
        ]);

        $webhookRes = $this->postJson('/webhook/pay2s', $payload);
        $webhookRes->assertOk()
            ->assertJson(['resultCode' => 0, 'message' => 'Successful']);

        $checkRes = $this->getJson('/api/check-payment/DH1812999001');
        $checkRes->assertOk()
            ->assertJson([
                'status' => 'paid',
                'order_status' => 'completed',
                'has_account' => true,
                'username' => 'Maiquyen88',
                'password' => 'Unlock888',
            ]);
        $this->assertStringContainsString('no-store', (string) $checkRes->headers->get('Cache-Control'));

        $order = Order::findOrFail($orderId);
        $this->assertSame('completed', $order->status);
        $this->assertSame($accId, (int) $order->account_id);
    }

    public function test_signed_pay2s_redirect_allocates_immediately_before_ipn_without_double_allocation(): void
    {
        DB::table('accounts')->insert([
            [
                'username' => 'Maiquyen01',
                'password' => 'Unlock101',
                'type' => 'Unlocktool',
                'is_available' => 1,
                'created_at' => now()->subDays(5),
            ],
            [
                'username' => 'Maiquyen02',
                'password' => 'Unlock202',
                'type' => 'Unlocktool',
                'is_available' => 1,
                'created_at' => now()->subDays(2),
            ],
        ]);

        $orderId = DB::table('orders')->insertGetId([
            'tracking_code' => 'DH1812999002',
            'order_code' => 2,
            'hours' => 6,
            'amount' => 10000,
            'status' => 'pending',
            'created_at' => now(),
        ]);

        $signedParams = $this->signPay2sPayload([
            'orderId' => (string) $orderId,
            'orderInfo' => 'DH1812999002',
            'amount' => '10000',
            'resultCode' => '0',
        ]);

        // Simulate Pay2S redirecting browser BEFORE IPN arrives (even without token/orderCode or with extra query params)
        $statusRes = $this->get('/order-status?' . http_build_query($signedParams));
        $statusRes->assertOk()
            ->assertSee('Maiquyen01')
            ->assertSee('Unlock101');
        $this->assertStringContainsString('no-store', (string) $statusRes->headers->get('Cache-Control'));

        // Later IPN arrives: must be idempotent and MUST NOT consume the second account
        $webhookRes = $this->postJson('/webhook/pay2s', $signedParams);
        $webhookRes->assertOk()
            ->assertJson(['resultCode' => 0]);

        $this->assertSame(1, Account::where('is_available', 0)->count());
        $this->assertSame(1, Account::where('is_available', 1)->count());
    }

    public function test_malformed_double_question_mark_redirect_and_home_session_fallback_deliver_account(): void
    {
        DB::table('prices')->insert([
            'hours' => 6,
            'price' => 10000,
        ]);

        $accId = DB::table('accounts')->insertGetId([
            'username' => 'Maiquyen77',
            'password' => 'Unlock777',
            'type' => 'Unlocktool',
            'is_available' => 0,
            'password_changed' => 0,
            'created_at' => now()->subDays(2),
        ]);

        $orderId = DB::table('orders')->insertGetId([
            'tracking_code' => 'DH1812999003',
            'order_code' => 3,
            'hours' => 6,
            'amount' => 10000,
            'status' => 'completed',
            'account_id' => $accId,
            'created_at' => now(),
            'paid_at' => now(),
            'expires_at' => now()->addHours(6),
        ]);

        // 1) Malformed URL where upstream appended ?partnerCode=... onto ?token=...&orderCode=...
        $malformedRes = $this->get("/order-status?token=DH1812999003&orderCode={$orderId}?partnerCode=PAY2STEST&resultCode=0");
        $malformedRes->assertOk()
            ->assertSee('Maiquyen77')
            ->assertSee('Unlock777');

        // 2) Mobile back-button fallback: returning to homepage with pending_order_redirect jumps straight to order-status once
        $homeRedirectRes = $this->withSession(['pending_order_redirect' => 'DH1812999003'])->get('/');
        $homeRedirectRes->assertRedirect('/order-status?orderCode=DH1812999003');

        // Next visit to homepage loads normally without redirecting again
        $normalHomeRes = $this->get('/');
        $normalHomeRes->assertOk();
    }
}
