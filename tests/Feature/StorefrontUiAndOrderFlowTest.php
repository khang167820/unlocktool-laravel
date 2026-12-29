<?php

namespace Tests\Feature;

use App\Helpers\OrderHelper;
use App\Models\Account;
use App\Models\Order;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StorefrontUiAndOrderFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();

        config([
            'services.pay2s.access_key' => 'test_access_key',
            'services.pay2s.secret_key' => 'test_secret_key',
            'services.pay2s.partner_code' => 'PAY2STEST',
            'services.pay2s.merchant_name' => 'UnlockTool Test',
        ]);

        Schema::dropIfExists('settings');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('prices');

        Schema::create('prices', function (Blueprint $table): void {
            $table->id();
            $table->integer('hours');
            $table->integer('price');
            $table->integer('night_price')->nullable();
            $table->string('night_start', 5)->nullable();
            $table->string('night_end', 5)->nullable();
            $table->string('type', 50)->default('Unlocktool');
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
            $table->integer('amount')->default(8000);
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
        Schema::dropIfExists('settings');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('prices');
        parent::tearDown();
    }

    public function test_super_storefront_renders_inter_fonts_quick_rent_all_27_services_and_valid_logo_files(): void
    {
        DB::table('prices')->insert([
            ['id' => 1, 'hours' => 6, 'price' => 8000],
            ['id' => 2, 'hours' => 12, 'price' => 14000],
            ['id' => 3, 'hours' => 24, 'price' => 20000],
            ['id' => 4, 'hours' => 72, 'price' => 45000],
        ]);

        DB::table('accounts')->insert([
            'username' => 'ut_ready_01',
            'password' => 'PassReady01',
            'is_available' => 1,
            'created_at' => now()->subDays(2),
        ]);

        $res = $this->get('/');
        $res->assertOk()
            ->assertSee('family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap', false)
            ->assertDontSee('display=optional', false)
            ->assertSee('id="heroQuickRentForm"', false)
            ->assertSee('id="serviceStoreGrid"', false)
            ->assertSee('id="filterAvailableOnly"', false)
            ->assertSee('MDM FixTool')
            ->assertSee('CF Tools')
            ->assertSee('TFM Pro Tool')
            ->assertSee('Borneo')
            ->assertSee('Mở Khóa iCloud / Off FMI')
            ->assertSee('"@type":"Product"', false)
            ->assertSee('"@type": "FAQPage"', false);

        $html = (string) $res->getContent();
        preg_match_all('/class="ut-svc-card\b/', $html, $cardMatches);
        $this->assertCount(27, $cardMatches[0], 'Homepage storefront must render all 27 service cards in SSR HTML.');

        preg_match_all('~images/services/[a-z0-9._-]+\.webp~i', $html, $imgMatches);
        $uniqueLogos = array_unique($imgMatches[0]);
        $this->assertCount(27, $uniqueLogos);
        foreach ($uniqueLogos as $relLogo) {
            $this->assertFileExists(public_path($relLogo), "Missing service logo asset: {$relLogo}");
        }
    }

    public function test_checkout_supports_get_refresh_error_redirects_without_405_and_cold_get_redirects_home(): void
    {
        DB::table('prices')->insert(['id' => 1, 'hours' => 6, 'price' => 8000]);
        DB::table('accounts')->insert([
            'username' => 'ut_ready_02',
            'password' => 'PassReady02',
            'is_available' => 1,
            'created_at' => now()->subDays(1),
        ]);

        // Cold GET /checkout without session or price_id redirects cleanly to home instead of 405
        $this->get('/checkout')->assertRedirect(route('home'));

        // POST /checkout stores price_id in session and renders unified stepper
        $postShow = $this->post(route('checkout.show'), ['price_id' => 1]);
        $postShow->assertOk()
            ->assertSee('Xác Nhận Tạo Đơn Thuê')
            ->assertSee('8.000 VNĐ');

        // Subsequent GET /checkout (browser refresh or back redirect) renders 200 OK instead of 405!
        $getRefresh = $this->get('/checkout');
        $getRefresh->assertOk()
            ->assertSee('Xác Nhận Tạo Đơn Thuê')
            ->assertSee('8.000 VNĐ');

        // Validation failure on POST /create-order (bad email) redirects cleanly back to GET /checkout with 200 OK
        $invalidEmailRes = $this->from('/checkout')->followingRedirects()->post(route('checkout.create'), [
            'price_id' => 1,
            'recaptcha_token' => 'valid-token',
            'customer_email' => 'not-an-email',
        ]);
        $invalidEmailRes->assertOk()
            ->assertSee('Xác Nhận Tạo Đơn Thuê');
    }

    public function test_create_order_handles_out_of_stock_gateway_failure_proxy_ipv6_chain_and_rate_limit(): void
    {
        DB::table('prices')->insert(['id' => 1, 'hours' => 6, 'price' => 8000]);

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.9,
            ], 200),
            'https://payment.pay2s.vn/v2/gateway/api/create' => Http::sequence()
                ->push(['status' => false, 'message' => 'Gateway error'], 500)
                ->push(['status' => false, 'message' => 'Gateway error'], 500)
                ->push(['status' => false, 'message' => 'Gateway error'], 500)
                ->push(['status' => true, 'payUrl' => 'https://payment.pay2s.vn/pay/ok1'], 200)
                ->push(['status' => true, 'payUrl' => 'https://payment.pay2s.vn/pay/ok2'], 200)
                ->push(['status' => true, 'payUrl' => 'https://payment.pay2s.vn/pay/ok3'], 200),
        ]);

        // 1. Out of stock before order creation: no order created, redirects back cleanly with message
        $this->post(route('checkout.show'), ['price_id' => 1])->assertOk();
        $noStockRes = $this->from('/checkout')->followingRedirects()->post(route('checkout.create'), [
            'price_id' => 1,
            'recaptcha_token' => 'tok',
        ]);
        $noStockRes->assertOk()->assertSee('Hiện tại đã hết tài khoản trống');
        $this->assertSame(0, Order::count());

        // Add an available account
        DB::table('accounts')->insert([
            'username' => 'ut_ready_03',
            'password' => 'PassReady03',
            'is_available' => 1,
            'created_at' => now()->subDays(2),
        ]);

        // 2. Pay2S gateway failure across all candidate banks rolls back the pending order
        $gwFailRes = $this->from('/checkout')->followingRedirects()->post(route('checkout.create'), [
            'price_id' => 1,
            'recaptcha_token' => 'tok',
            'bank' => 'MBB',
        ]);
        $gwFailRes->assertOk()->assertSee('Tạo link thanh toán thất bại');
        $this->assertSame(0, Order::count());

        // 3. Long comma-separated IPv6 X-Forwarded-For chain (> 65 chars) extracts first valid IP safely
        $longXff = '2402:800:61c5:abcd:1111:2222:3333:4444, 2400:cb00:2048:1::c629:d7a2, 172.70.142.15';
        for ($i = 1; $i <= 3; $i++) {
            $okRes = $this->withHeaders(['X-Forwarded-For' => $longXff])->post(route('checkout.create'), [
                'price_id' => 1,
                'recaptcha_token' => 'tok',
                'bank' => 'MBB',
                'customer_email' => 'customer@example.com',
            ]);
            $okRes->assertRedirect();
        }

        $latestOrder = Order::latest('id')->firstOrFail();
        $this->assertSame('2402:800:61c5:abcd:1111:2222:3333:4444', $latestOrder->ip_address);
        $this->assertLessThanOrEqual(45, strlen((string) $latestOrder->ip_address));

        // 4. 4th order within 1 minute from same IP is blocked with HTTP 429 Too Many Requests
        $rateLimited = $this->withHeaders(['X-Forwarded-For' => $longXff])->post(route('checkout.create'), [
            'price_id' => 1,
            'recaptcha_token' => 'tok',
            'bank' => 'MBB',
        ]);
        $rateLimited->assertStatus(429);
    }

    public function test_bank_switch_on_payment_page_and_expired_or_rotated_credential_protection(): void
    {
        DB::table('prices')->insert(['id' => 1, 'hours' => 6, 'price' => 8000]);
        $accId = DB::table('accounts')->insertGetId([
            'username' => 'ut_secure_09',
            'password' => 'SecretPass99',
            'is_available' => 1,
            'created_at' => now()->subDays(3),
        ]);

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true, 'score' => 0.9], 200),
            'https://payment.pay2s.vn/v2/gateway/api/create' => Http::response([
                'status' => true,
                'payUrl' => 'https://payment.pay2s.vn/pay/switch-test',
            ], 200),
        ]);

        $this->post(route('checkout.create'), [
            'price_id' => 1,
            'recaptcha_token' => 'tok',
            'bank' => 'MBB',
        ])->assertRedirect();

        $order = Order::latest('id')->firstOrFail();

        // Switching bank tab on /payment/{code}?bank=VCB displays VCB receiving details & VietQR
        $vcbBank = OrderHelper::getBankInfo('VCB');
        $payVcb = $this->get(route('checkout.payment', ['code' => $order->tracking_code, 'bank' => 'VCB']));
        $payVcb->assertOk()
            ->assertSee($vcbBank['account'])
            ->assertSee($order->tracking_code);

        // Allocate account and verify active order-status reveals username & password
        $order->update([
            'status' => 'completed',
            'account_id' => $accId,
            'paid_at' => now(),
            'expires_at' => now()->addHours(6),
        ]);
        DB::table('accounts')->where('id', $accId)->update(['is_available' => 0, 'password_changed' => 0]);

        $this->get(route('order.status', ['orderCode' => $order->tracking_code]))
            ->assertOk()
            ->assertSee('ut_secure_09')
            ->assertSee('SecretPass99');

        // Once password_changed=1 (or expired), password MUST NOT leak on /order-status or /api/check-payment
        DB::table('accounts')->where('id', $accId)->update(['password_changed' => 1]);

        $this->get(route('order.status', ['orderCode' => $order->tracking_code]))
            ->assertOk()
            ->assertSee('ut_secure_09')
            ->assertDontSee('SecretPass99');

        $this->getJson('/api/check-payment/' . $order->tracking_code)
            ->assertOk()
            ->assertJsonMissing(['password' => 'SecretPass99']);
    }
}
