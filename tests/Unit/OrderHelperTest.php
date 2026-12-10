<?php

namespace Tests\Unit;

use App\Helpers\OrderHelper;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OrderHelperTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('settings');
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('settings');
        parent::tearDown();
    }

    public function test_mb_bank_is_the_default_receiving_account(): void
    {
        $bank = OrderHelper::getBankInfo();

        $this->assertSame('MBB', $bank['bank_code']);
        $this->assertSame('mbb', $bank['pay2s_bank_id']);
        $this->assertSame('0355610980', $bank['account']);
        $this->assertStringContainsString(
            '970422-0355610980-compact.png',
            OrderHelper::generateQRUrl(12000, 'DH1012123456')
        );
    }

    public function test_customer_can_explicitly_select_acb(): void
    {
        $bank = OrderHelper::getBankInfo('acb');

        $this->assertSame('ACB', $bank['bank_code']);
        $this->assertSame('acb', $bank['pay2s_bank_id']);
        $this->assertSame('20867091', $bank['account']);
        $this->assertStringContainsString(
            '970416-20867091-compact.png',
            OrderHelper::generateQRUrl(12000, 'DH1012123456', 'ACB')
        );
    }

    public function test_customer_can_explicitly_select_vietcombank(): void
    {
        $bank = OrderHelper::getBankInfo('vcb');

        $this->assertSame('VCB', $bank['bank_code']);
        $this->assertSame('vcb', $bank['pay2s_bank_id']);
        $this->assertSame('0261003476588', $bank['account']);
        $this->assertStringContainsString(
            '970436-0261003476588-compact.png',
            OrderHelper::generateQRUrl(12000, 'DH1012123456', 'VCB')
        );
    }

    public function test_disabled_default_bank_falls_back_to_an_enabled_account(): void
    {
        config()->set('payment-banks.accounts.MBB.enabled', false);
        config()->set('payment-banks.default', 'MBB');

        $bank = OrderHelper::getBankInfo('MBB');

        $this->assertSame('ACB', $bank['bank_code']);
        $this->assertArrayNotHasKey('MBB', OrderHelper::getAvailableBanks());
    }

    public function test_admin_setting_can_disable_acb_and_override_default_and_account(): void
    {
        DB::table('settings')->insert([
            ['key' => 'payment_bank_acb_enabled', 'value' => '0'],
            ['key' => 'payment_bank_vcb_account', 'value' => '9988776655'],
            ['key' => 'payment_bank_default', 'value' => 'VCB'],
        ]);

        $available = OrderHelper::getAvailableBanks();

        $this->assertArrayNotHasKey('ACB', $available);
        $this->assertSame('VCB', OrderHelper::getBankInfo()['bank_code']);
        $this->assertSame('VCB', OrderHelper::getBankInfo('ACB')['bank_code']);
        $this->assertSame('9988776655', OrderHelper::getBankInfo('VCB')['account']);
    }

    public function test_works_safely_when_settings_table_does_not_exist(): void
    {
        Schema::dropIfExists('settings');

        $banks = OrderHelper::getAvailableBanks();

        $this->assertArrayHasKey('MBB', $banks);
        $this->assertArrayHasKey('ACB', $banks);
        $this->assertArrayHasKey('VCB', $banks);
    }
}
