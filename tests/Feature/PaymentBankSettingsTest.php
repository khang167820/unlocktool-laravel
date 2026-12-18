<?php

namespace Tests\Feature;

use App\Helpers\OrderHelper;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PaymentBankSettingsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('settings');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('prices');

        Schema::create('prices', function (Blueprint $table) {
            $table->id();
            $table->integer('hours');
            $table->integer('price');
            $table->integer('night_price')->nullable();
            $table->string('night_start', 5)->default('21:00');
            $table->string('night_end', 5)->default('09:00');
            $table->string('type', 50)->default('Unlocktool');
            $table->integer('original_price')->nullable();
            $table->integer('discount_percent')->nullable();
            $table->string('promo_badge', 50)->nullable();
            $table->dateTime('promo_end')->nullable();
        });

        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('username', 100);
            $table->string('password', 100);
            $table->boolean('is_available')->default(true);
            $table->timestamp('rental_expires_at')->nullable();
            $table->string('rental_order_code')->nullable();
            $table->string('type')->default('Unlocktool');
            $table->text('note')->nullable();
            $table->boolean('password_changed')->default(false);
            $table->date('note_date')->nullable();
            $table->date('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code', 64);
            $table->integer('hours');
            $table->integer('amount');
            $table->string('status', 20);
            $table->unsignedBigInteger('account_id')->nullable();
            $table->dateTime('created_at');
            $table->dateTime('paid_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->bigInteger('order_code')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('customer_email')->nullable();
        });

        DB::table('prices')->insert([
            'id' => 1,
            'hours' => 6,
            'price' => 12000,
            'type' => 'Unlocktool',
        ]);

        DB::table('accounts')->insert([
            'id' => 1,
            'username' => 'unlock_test_1',
            'password' => 'Pass123',
            'is_available' => 1,
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('prices');
        parent::tearDown();
    }

    public function test_admin_settings_page_auto_creates_settings_table_and_lists_banks(): void
    {
        $response = $this->withSession(['admin_logged_in' => true])
            ->get(route('admin.settings'));

        $response->assertOk()
            ->assertSee('Cài đặt Thanh toán')
            ->assertSee('MBB')
            ->assertSee('ACB')
            ->assertSee('VCB');

        $this->assertTrue(Schema::hasTable('settings'));
    }

    public function test_admin_cannot_disable_all_payment_banks(): void
    {
        $response = $this->withSession(['admin_logged_in' => true])
            ->from(route('admin.settings'))
            ->post(route('admin.settings.save'), [
                'payment_bank_mbb_enabled' => '0',
                'payment_bank_acb_enabled' => '0',
                'payment_bank_vcb_enabled' => '0',
            ]);

        $response->assertRedirect(route('admin.settings'))
            ->assertSessionHas('error', 'Phải bật ít nhất một ngân hàng nhận tiền.');
    }

    public function test_admin_can_disable_acb_when_under_maintenance_and_save_settings(): void
    {
        $response = $this->withSession(['admin_logged_in' => true])
            ->from(route('admin.settings'))
            ->post(route('admin.settings.save'), [
                'payment_bank_mbb_enabled' => '1',
                'payment_bank_mbb_account' => '0355610980',
                'payment_bank_mbb_owner' => 'MAI THI THU QUYEN',
                'payment_bank_acb_enabled' => '0',
                'payment_bank_acb_account' => '20867091',
                'payment_bank_acb_owner' => 'MAI THI THU QUYEN',
                'payment_bank_vcb_enabled' => '1',
                'payment_bank_vcb_account' => '0261003476588',
                'payment_bank_vcb_owner' => 'MAI THI THU QUYEN',
                'payment_bank_default' => 'ACB', // Disabled bank should auto-promote an enabled default
            ]);

        $response->assertRedirect(route('admin.settings'))
            ->assertSessionHas('success');

        $available = OrderHelper::getAvailableBanks();
        $this->assertArrayHasKey('MBB', $available);
        $this->assertArrayHasKey('VCB', $available);
        $this->assertArrayNotHasKey('ACB', $available);
        $this->assertSame('MBB', OrderHelper::getBankInfo()['bank_code']);
    }

    public function test_checkout_page_only_displays_enabled_banks(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            'key' => 'payment_bank_acb_enabled',
            'value' => '0',
        ]);

        $response = $this->post(route('checkout.show'), ['price_id' => 1]);

        $response->assertOk()
            ->assertSee('value="MBB"', false)
            ->assertSee('value="VCB"', false)
            ->assertDontSee('value="ACB"', false);
    }

    public function test_create_order_sends_selected_enabled_bank_to_pay2s_and_excludes_disabled_acb(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            ['key' => 'payment_bank_acb_enabled', 'value' => '0'],
            ['key' => 'payment_bank_mbb_enabled', 'value' => '1'],
            ['key' => 'payment_bank_vcb_enabled', 'value' => '1'],
        ]);

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.9,
            ], 200),
            'https://payment.pay2s.vn/v2/gateway/api/create' => Http::response([
                'status' => true,
                'payUrl' => 'https://payment.pay2s.vn/pay/test-vcb',
            ], 200),
        ]);

        $response = $this->post(route('checkout.create'), [
            'price_id' => 1,
            'recaptcha_token' => 'test-token',
            'bank' => 'VCB',
        ]);

        $createdOrder = DB::table('orders')->latest('id')->first();
        $this->assertNotNull($createdOrder);
        $response->assertRedirect(route('checkout.payment', [
            'code' => $createdOrder->tracking_code,
            'bank' => 'VCB',
        ]));

        Http::assertSent(function (Request $request): bool {
            if ($request->url() !== 'https://payment.pay2s.vn/v2/gateway/api/create') {
                return false;
            }

            $bankAccounts = $request['bankAccounts'] ?? [];

            return count($bankAccounts) === 1
                && $bankAccounts[0]['bank_id'] === 'vcb'
                && $bankAccounts[0]['account_number'] === '0261003476588';
        });
    }

    public function test_guest_cannot_access_or_save_admin_bank_settings(): void
    {
        $this->get(route('admin.settings'))
            ->assertRedirect(route('admin.login'));

        $this->post(route('admin.settings.save'), [
            'payment_bank_mbb_enabled' => '1',
        ])->assertRedirect(route('admin.login'));
    }

    public function test_create_order_falls_back_to_next_enabled_bank_if_primary_pay2s_bank_fails(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            ['key' => 'payment_bank_mbb_enabled', 'value' => '1'],
            ['key' => 'payment_bank_acb_enabled', 'value' => '1'],
            ['key' => 'payment_bank_vcb_enabled', 'value' => '0'],
        ]);

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.9,
            ], 200),
            'https://payment.pay2s.vn/v2/gateway/api/create' => Http::sequence()
                ->push(['status' => false, 'message' => 'Bank not linked'], 200)
                ->push(['status' => true, 'payUrl' => 'https://payment.pay2s.vn/pay/fallback-acb'], 200),
        ]);

        $response = $this->post(route('checkout.create'), [
            'price_id' => 1,
            'recaptcha_token' => 'test-token',
            'bank' => 'MBB',
        ]);

        $createdOrder = DB::table('orders')->latest('id')->first();
        $this->assertNotNull($createdOrder);
        $response->assertRedirect(route('checkout.payment', [
            'code' => $createdOrder->tracking_code,
            'bank' => 'ACB',
        ]));

        $pay2sRequests = Http::recorded(fn (Request $req) => $req->url() === 'https://payment.pay2s.vn/v2/gateway/api/create')->values();
        $this->assertCount(2, $pay2sRequests);
        $this->assertSame('mbb', $pay2sRequests[0][0]['bankAccounts'][0]['bank_id']);
        $this->assertSame('acb', $pay2sRequests[1][0]['bankAccounts'][0]['bank_id']);
    }

    public function test_checkout_page_shows_single_bank_summary_when_only_one_bank_is_enabled(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            ['key' => 'payment_bank_mbb_enabled', 'value' => '1'],
            ['key' => 'payment_bank_acb_enabled', 'value' => '0'],
            ['key' => 'payment_bank_vcb_enabled', 'value' => '0'],
        ]);

        $response = $this->post(route('checkout.show'), ['price_id' => 1]);

        $response->assertOk()
            ->assertSee('<input type="hidden" name="bank" value="MBB">', false)
            ->assertSee('MB Bank')
            ->assertDontSee('Chọn ngân hàng nhận chuyển khoản');
    }
}
