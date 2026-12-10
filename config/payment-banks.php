<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Vietnamese bank-transfer accounts (Pay2S linked)
    |--------------------------------------------------------------------------
    |
    | Keep more than one Pay2S-linked account available so customers can pay
    | through another bank when one bank (e.g. ACB) is under maintenance.
    | Disabling an account in Admin Settings hides it from checkout and falls
    | back to the next enabled account.
    |
    */
    'default' => strtoupper((string) env('PAYMENT_BANK_DEFAULT', 'MBB')),

    'accounts' => [
        'MBB' => [
            'bank_code' => 'MBB',
            'pay2s_bank_id' => 'mbb',
            'bin' => '970422',
            'account' => env('PAYMENT_BANK_MBB_ACCOUNT', '0355610980'),
            'owner' => env('PAYMENT_BANK_MBB_OWNER', 'MAI THI THU QUYEN'),
            'name' => 'MB Bank',
            'logo' => '/images/banks/mb.webp',
            'checkout_badge' => 'Khuyên dùng',
            'enabled' => filter_var(env('PAYMENT_BANK_MBB_ENABLED', true), FILTER_VALIDATE_BOOL),
        ],
        'ACB' => [
            'bank_code' => 'ACB',
            'pay2s_bank_id' => 'acb',
            'bin' => '970416',
            'account' => env('PAYMENT_BANK_ACB_ACCOUNT', env('BANK_ACCOUNT', '20867091')),
            'owner' => env('PAYMENT_BANK_ACB_OWNER', env('BANK_OWNER', 'MAI THI THU QUYEN')),
            'name' => 'ACB - Á Châu',
            'logo' => '/images/banks/acb.webp',
            'checkout_badge' => null,
            'enabled' => filter_var(env('PAYMENT_BANK_ACB_ENABLED', true), FILTER_VALIDATE_BOOL),
        ],
        'VCB' => [
            'bank_code' => 'VCB',
            'pay2s_bank_id' => 'vcb',
            'bin' => '970436',
            'account' => env('PAYMENT_BANK_VCB_ACCOUNT', '0261003476588'),
            'owner' => env('PAYMENT_BANK_VCB_OWNER', 'MAI THI THU QUYEN'),
            'name' => 'Vietcombank',
            'logo' => '/images/banks/vcb.webp',
            'checkout_badge' => 'Có thể chậm hơn',
            'enabled' => filter_var(env('PAYMENT_BANK_VCB_ENABLED', true), FILTER_VALIDATE_BOOL),
        ],
    ],
];
