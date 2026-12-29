@extends('layouts.app')

@section('title', 'Thuê Tài Khoản UnlockTool Từ 8K – Tự Động 24/7')

@section('meta_description', 'Thuê tài khoản UnlockTool giá rẻ chỉ từ 8.000đ. Hệ thống tự động 24/7, nhận tài khoản ngay 30 giây. Hỗ trợ FRP Bypass Samsung, Xiaomi. Uy tín 6.500+ đơn.')

@section('head')
@endsection

@section('schema')
@php
    $schemaPrices = isset($allPrices) ? collect($allPrices) : collect();
    $lowPriceVal = $schemaPrices->min(fn ($p) => $p->effective_price ?? $p->price) ?: 8000;
    $highPriceVal = $schemaPrices->max(fn ($p) => $p->effective_price ?? $p->price) ?: 220000;
    $offerAvailability = ($availableCount ?? 1) > 0
        ? 'https://schema.org/InStock'
        : 'https://schema.org/OutOfStock';
    $validUntil = now()->addMonths(6)->format('Y-m-d');

    $offerItems = $schemaPrices->map(function ($p) use ($offerAvailability, $validUntil) {
        return [
            '@type' => 'Offer',
            'name' => 'Thuê UnlockTool ' . \App\Helpers\OrderHelper::displayPackageName((int) $p->hours),
            'price' => (string) ($p->effective_price ?? $p->price),
            'priceCurrency' => 'VND',
            'availability' => $offerAvailability,
            'priceValidUntil' => $validUntil,
            'url' => 'https://unlocktool.us/#account-table',
        ];
    })->values()->all();

    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        '@id' => 'https://unlocktool.us/#unlocktool-rental',
        'name' => 'Thuê Tài Khoản UnlockTool Tự Động 24/7',
        'description' => 'Dịch vụ cho thuê tài khoản UnlockTool bản quyền giá rẻ từ 8.000đ, giao tự động 15 giây sau thanh toán. Hỗ trợ xóa FRP Samsung, Xiaomi, Oppo, Vivo, bypass iCloud.',
        'image' => ['https://unlocktool.us/images/og-unlocktool.jpg'],
        'brand' => ['@type' => 'Brand', 'name' => 'UnlockTool.us'],
        'offers' => [
            '@type' => 'AggregateOffer',
            'url' => 'https://unlocktool.us/#account-table',
            'lowPrice' => (string) $lowPriceVal,
            'highPrice' => (string) $highPriceVal,
            'priceCurrency' => 'VND',
            'offerCount' => (string) max(1, count($offerItems)),
            'availability' => $offerAvailability,
            'offers' => $offerItems,
        ],
    ];
    $jsonLdFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP;
@endphp
<script type="application/ld+json">{!! json_encode($productSchema, $jsonLdFlags) !!}</script>
@verbatim
<!-- 1. Organization Schema (with E-E-A-T Founder Entity) -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Organization",
    "@id": "https://unlocktool.us/#organization",
    "name": "UnlockTool.us",
    "alternateName": "Thuê UnlockTool Giá Rẻ Tự Động 24/7",
    "url": "https://unlocktool.us",
    "logo": "https://unlocktool.us/images/logo.jpg",
    "description": "Hệ thống cho thuê tài khoản UnlockTool tự động 24/7. Giá cạnh tranh từ 8.000đ, nhận tài khoản ngay 15 giây sau thanh toán.",
    "founder": {
        "@type": "Person",
        "@id": "https://unlocktool.us/tac-gia/tran-ke-khang#person",
        "name": "Trần Kế Khang",
        "jobTitle": "Founder & Kỹ thuật viên GSM",
        "url": "https://unlocktool.us/tac-gia/tran-ke-khang",
        "sameAs": ["https://www.facebook.com/trankekhang07082000/"]
    },
    "contactPoint": [
        {
            "@type": "ContactPoint",
            "telephone": "+84799161640",
            "contactType": "customer service",
            "areaServed": "VN",
            "availableLanguage": "Vietnamese"
        },
        {
            "@type": "ContactPoint",
            "telephone": "+84777333763",
            "contactType": "sales",
            "areaServed": "VN",
            "availableLanguage": "Vietnamese"
        }
    ],
    "sameAs": [
        "https://thuetaikhoan.com.vn",
        "https://zalo.me/0799161640",
        "https://zalo.me/0777333763"
    ]
}
</script>

<!-- 2. WebSite Schema -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebSite",
    "@id": "https://unlocktool.us/#website",
    "name": "UnlockTool.us",
    "url": "https://unlocktool.us",
    "publisher": {"@id": "https://unlocktool.us/#organization"},
    "description": "Hệ thống cho thuê tài khoản UnlockTool, Griffin, Samsung Tool tự động 24/7",
    "inLanguage": "vi"
}
</script>

<!-- 4. FAQPage Schema -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "UnlockTool là gì?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "UnlockTool là phần mềm chuyên dụng dùng để mở khóa điện thoại, xóa FRP, bypass iCloud, xóa Mi Account. Hỗ trợ Samsung, Xiaomi, Oppo, Vivo, Realme, iPhone."
            }
        },
        {
            "@type": "Question",
            "name": "Thuê UnlockTool bao lâu nhận được tài khoản?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Hệ thống tự động 24/7, nhận tài khoản ngay lập tức (30 giây đến 1 phút) sau khi thanh toán thành công."
            }
        },
        {
            "@type": "Question",
            "name": "Có thể đổi máy tính khi đang thuê không?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Không. UnlockTool quy định đổi PC sau mỗi 6 giờ. Nếu đăng nhập máy thứ 2 khi chưa đủ thời gian, hệ thống sẽ báo lỗi."
            }
        },
        {
            "@type": "Question",
            "name": "Thời gian thuê tính như thế nào?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Tính real-time từ lúc nhận tài khoản. Đếm ngược liên tục 24/7, kể cả khi tắt máy."
            }
        },
        {
            "@type": "Question",
            "name": "Thanh toán bằng hình thức nào?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Chuyển khoản tất cả ngân hàng Việt Nam. Hệ thống xác nhận tự động qua QR code hoặc nội dung chuyển khoản."
            }
        },
        {
            "@type": "Question",
            "name": "Cần chuẩn bị gì trước khi thuê UnlockTool?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Tải sẵn phần mềm UnlockTool từ trang chủ, cài Driver đầy đủ cho dòng máy cần làm để tiết kiệm thời gian thuê."
            }
        },
        {
            "@type": "Question",
            "name": "UnlockTool hỗ trợ những dòng máy nào?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Samsung, Xiaomi/Redmi/POCO, Oppo, Vivo, Realme, Huawei, LG, Motorola, iPhone. Hỗ trợ FRP Bypass, Flash, Unlock Network, Mi Account Remove."
            }
        },
        {
            "@type": "Question",
            "name": "Giá đại lý thuê UnlockTool có không?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Có. Liên hệ Zalo 0799161640 hoặc 0777333763 để nhận giá đại lý tốt nhất cho cửa hàng."
            }
        },
        {
            "@type": "Question",
            "name": "Quên thông tin tài khoản thì sao?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Tra cứu lại bằng mã đơn hoặc nội dung chuyển khoản trên website, hoặc liên hệ Zalo để được hỗ trợ."
            }
        }
    ]
}
</script>

<!-- 5. BreadcrumbList Schema -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Trang chủ",
            "item": "https://unlocktool.us"
        }
    ]
}
</script>

<!-- 6. WebPage Schema -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "@id": "https://unlocktool.us/#webpage",
    "url": "https://unlocktool.us/",
    "name": "Thuê UnlockTool Giá Rẻ Từ 8K - Tự Động 24/7 | UnlockTool.us",
    "description": "Thuê tài khoản UnlockTool giá rẻ từ 8.000đ. Hệ thống tự động 24/7, nhận tài khoản ngay sau thanh toán.",
    "isPartOf": {"@id": "https://unlocktool.us/#website"},
    "about": {"@id": "https://unlocktool.us/#organization"},
    "inLanguage": "vi",
    "potentialAction": [{"@type": "ReadAction", "target": ["https://unlocktool.us/"]}]
}
</script>
@endverbatim
@endsection

@section('content')
@php
    $pricesList = isset($allPrices) ? collect($allPrices) : collect();
    $quickPrices = $pricesList->take(4)->values();
    $firstQuickPrice = $quickPrices->first();
    $minPriceDisplay = $firstQuickPrice
        ? number_format((int) ($firstQuickPrice->effective_price ?? $firstQuickPrice->price), 0, ',', '.') . 'đ'
        : '8.000đ';

    $storeServices = [
        ['name' => 'UnlockTool', 'cat' => 'multi', 'href' => '#bang-tai-khoan', 'external' => false, 'img' => 'images/services/unlocktool.webp', 'alt' => 'Thuê tài khoản UnlockTool giá rẻ', 'desc' => 'FRP, Bootloader, MiCloud, Off FMI', 'badge' => 'Từ ' . $minPriceDisplay, 'bclass' => 'brand', 'flagship' => true, 'kw' => 'unlocktool frp bootloader xiaomi samsung iphone'],
        ['name' => 'Vietmap Live', 'cat' => 'multi', 'href' => 'https://thuetaikhoan.com.vn/thue-vietmap', 'external' => true, 'img' => 'images/services/vietmap.webp', 'alt' => 'Thuê Vietmap Live Pro bản đồ', 'desc' => 'Bản đồ cảnh báo tốc độ, camera', 'badge' => 'Phổ biến', 'bclass' => 'emerald', 'flagship' => false, 'kw' => 'vietmap live pro ban do giao thong'],
        ['name' => 'Samsung Tool', 'cat' => 'samsung', 'href' => 'https://thuetaikhoan.com.vn/thue-samsung-tool', 'external' => true, 'img' => 'images/services/samsung-tool.webp', 'alt' => 'Thuê Samsung Tool bypass KG Lock', 'desc' => 'FRP, Mở mạng, Flash Samsung', 'badge' => 'Phổ biến', 'bclass' => 'brand', 'flagship' => false, 'kw' => 'samsung tool celltool frp network unlock'],
        ['name' => 'DFT Pro', 'cat' => 'frp', 'href' => 'https://thuetaikhoan.com.vn/thue-dft', 'external' => true, 'img' => 'images/services/dft-pro.webp', 'alt' => 'Thuê DFT Pro unlock Samsung Xiaomi', 'desc' => 'Chuyên Xiaomi, MTK & Samsung', 'badge' => 'Bán chạy', 'bclass' => 'brand', 'flagship' => false, 'kw' => 'dft pro xiaomi mtk mediatek samsung'],
        ['name' => 'Griffin Unlocker', 'cat' => 'multi', 'href' => 'https://thuetaikhoan.com.vn/thue-griffin', 'external' => true, 'img' => 'images/services/griffin.webp', 'alt' => 'Thuê tài khoản Griffin Unlocker', 'desc' => 'iPhone, Samsung, OneClick Pro', 'badge' => 'Premium', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'griffin unlocker premium iphone samsung'],
        ['name' => 'Chimera Tool', 'cat' => 'multi', 'href' => 'https://thuetaikhoan.com.vn/thue-chimera-tool', 'external' => true, 'img' => 'images/services/chimera.webp', 'alt' => 'Thuê Chimera Tool unlock điện thoại', 'desc' => 'Samsung, Huawei, Xiaomi, IMEI', 'badge' => 'Bản quyền', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'chimera tool samsung huawei imei'],
        ['name' => 'TSM Tool', 'cat' => 'frp', 'href' => 'https://thuetaikhoan.com.vn/thue-tsm', 'external' => true, 'img' => 'images/services/tsm.webp', 'alt' => 'Thuê TSM Tool bypass FRP', 'desc' => 'Xóa FRP, MDM đa dòng Android', 'badge' => 'Từ 9K', 'bclass' => 'brand', 'flagship' => false, 'kw' => 'tsm tool pro frp mdm'],
        ['name' => 'Android Multitool', 'cat' => 'frp', 'href' => 'https://thuetaikhoan.com.vn/thue-amt', 'external' => true, 'img' => 'images/services/amt.webp', 'alt' => 'Thuê Android Multitool AMT', 'desc' => 'Vivo, Xiaomi, Tecno, Infinix', 'badge' => 'Từ 7.5K', 'bclass' => 'brand', 'flagship' => false, 'kw' => 'amt android multitool vivo tecno infinix'],
        ['name' => 'EFT Pro', 'cat' => 'multi', 'href' => 'https://thuetaikhoan.com.vn/thue-eft-pro', 'external' => true, 'img' => 'images/services/eft-pro.webp', 'alt' => 'Thuê EFT Pro Dongle FRP bypass', 'desc' => 'FRP Samsung Exynos, Qualcomm', 'badge' => '2 gói thuê', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'eft pro dongle samsung exynos frp'],
        ['name' => 'Sigma Plus', 'cat' => 'multi', 'href' => 'https://thuetaikhoan.com.vn/thue-sigma-plus', 'external' => true, 'img' => 'images/services/sigma-plus.webp', 'alt' => 'Thuê Sigma Plus unlock điện thoại', 'desc' => 'Chuyên Huawei, Honor, MTK', 'badge' => '4 gói thuê', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'sigma plus huawei honor mtk'],
        ['name' => 'Cheetah Tool', 'cat' => 'samsung', 'href' => 'https://thuetaikhoan.com.vn/thue-cheetah-tool', 'external' => true, 'img' => 'images/services/cheetah-tool.webp', 'alt' => 'Thuê Cheetah Tool unlock điện thoại', 'desc' => 'FRP, Sửa IMEI, Mở khóa màn hình', 'badge' => 'Bản Pro', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'cheetah tool pro samsung imei frp'],
        ['name' => 'Android Win Tool', 'cat' => 'frp', 'href' => 'https://thuetaikhoan.com.vn/thue-androidwintool', 'external' => true, 'img' => 'images/services/androidwintool.webp', 'alt' => 'Thuê Android Win Tool GSM', 'desc' => 'FRP Bypass, Unlock Bootloader', 'badge' => '2 gói thuê', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'android win tool awt frp bootloader'],
        ['name' => 'KG Killer', 'cat' => 'samsung', 'href' => 'https://thuetaikhoan.com.vn/thue-kg-killer', 'external' => true, 'img' => 'images/services/kg-killer.webp', 'alt' => 'Thuê KG Killer xóa Knox Guard', 'desc' => 'Xóa Knox Guard, Gỡ IT Admin', 'badge' => 'Từ 14K', 'bclass' => 'brand', 'flagship' => false, 'kw' => 'kg killer knox guard mdm it admin samsung'],
        ['name' => 'Hydra Tool', 'cat' => 'frp', 'href' => 'https://thuetaikhoan.com.vn/thue-hydra-tool', 'external' => true, 'img' => 'images/services/hydra-tool.webp', 'alt' => 'Thuê Hydra Tool unlock điện thoại', 'desc' => 'Xóa FRP, IMEI, Flash MTK/QCOM', 'badge' => 'Đa năng', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'hydra tool mtk qualcomm frp flash'],
        ['name' => 'Pandora Z3X', 'cat' => 'frp', 'href' => 'https://thuetaikhoan.com.vn/thue-pandora-tool', 'external' => true, 'img' => 'images/services/pandora-tool.webp', 'alt' => 'Thuê Pandora Tool Z3X MTK SPD', 'desc' => 'Chuyên sâu chip MTK & Unisoc', 'badge' => 'Z3X Team', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'pandora tool z3x mtk spd unisoc nvram'],
        ['name' => 'Z3X Samsung', 'cat' => 'samsung', 'href' => 'https://thuetaikhoan.com.vn/thue-z3x-samsung-tool', 'external' => true, 'img' => 'images/services/z3x-samsung-tool.webp', 'alt' => 'Thuê Z3X Samsung Tool PRO', 'desc' => 'Samsung Galaxy IMEI, Network, FRP', 'badge' => 'SamsTool', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'z3x samsung tool pro samstool efs imei'],
        ['name' => 'Octoplus', 'cat' => 'samsung', 'href' => 'https://thuetaikhoan.com.vn/thue-octoplus-frp-tool', 'external' => true, 'img' => 'images/services/octoplus.webp', 'alt' => 'Thuê Octoplus Samsung Huawei FRP Tool', 'desc' => 'Samsung, Huawei & FRP 3-in-1', 'badge' => '3-in-1', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'octoplus frp samsung huawei dongle'],
        ['name' => 'TMT Pro Tool', 'cat' => 'frp', 'href' => 'https://thuetaikhoan.com.vn/thue-tmt-pro', 'external' => true, 'img' => 'images/services/tmt-pro.webp', 'alt' => 'Thuê TMT Pro Tool xóa FRP sửa IMEI', 'desc' => 'FRP Android 12–16, Sửa IMEI', 'badge' => 'Mới', 'bclass' => 'emerald', 'flagship' => false, 'kw' => 'tmt pro tool frp android 16 imei'],
        ['name' => 'ArabFRP', 'cat' => 'frp', 'href' => 'https://thuetaikhoan.com.vn/thue-arabfrp-pro', 'external' => true, 'img' => 'images/services/arabfrp.webp', 'alt' => 'Thuê ArabFRP Pro xóa FRP', 'desc' => 'FRP 2 Giờ, Xiaomi & Huawei ID', 'badge' => 'Từ 13K', 'bclass' => 'brand', 'flagship' => false, 'kw' => 'arabfrp pro xiaomi huawei frp'],
        ['name' => 'MDM FixTool', 'cat' => 'samsung', 'href' => 'https://thuetaikhoan.com.vn/thue-mdm-fixtool', 'external' => true, 'img' => 'images/services/mdm-fixtool.webp', 'alt' => 'Thuê MDM FixTool xóa KG gỡ MDM', 'desc' => 'KG Unlock, Gỡ Android MDM', 'badge' => 'Mới', 'bclass' => 'emerald', 'flagship' => false, 'kw' => 'mdm fixtool beta kg unlock knox samsung'],
        ['name' => 'CF Tools', 'cat' => 'frp', 'href' => 'https://thuetaikhoan.com.vn/thue-cf-tool', 'external' => true, 'img' => 'images/services/cf-tool.webp', 'alt' => 'Thuê CF Tools xóa FRP Android', 'desc' => 'Công cụ mở khóa & FRP Android', 'badge' => 'Mới', 'bclass' => 'emerald', 'flagship' => false, 'kw' => 'cf tools android frp'],
        ['name' => 'TFM Pro Tool', 'cat' => 'frp', 'href' => 'https://thuetaikhoan.com.vn/thue-tfm-pro', 'external' => true, 'img' => 'images/services/tfm-pro.webp', 'alt' => 'Thuê TFM Pro Tool xóa FRP flash firmware', 'desc' => 'Thuê 6 Giờ, FRP Samsung/OPPO', 'badge' => 'Mới', 'bclass' => 'emerald', 'flagship' => false, 'kw' => 'tfm pro tool samsung oppo realme frp'],
        ['name' => 'Borneo', 'cat' => 'schematic', 'href' => 'https://thuetaikhoan.com.vn/ghep-so-do-borneo', 'external' => true, 'img' => 'images/services/borneo.webp', 'alt' => 'Ghép sơ đồ Borneo Schematics', 'desc' => 'Sơ đồ & Bitmap 15.000+ model', 'badge' => 'Phổ biến', 'bclass' => 'emerald', 'flagship' => false, 'kw' => 'borneo schematics ghep so do bitmap mainboard'],
        ['name' => 'JCID', 'cat' => 'schematic', 'href' => 'https://thuetaikhoan.com.vn/ghep-so-do-jc', 'external' => true, 'img' => 'images/services/jcid.webp', 'alt' => 'Ghép sơ đồ JCID Drawings', 'desc' => 'Sơ đồ chuyên sâu iPhone, iPad', 'badge' => 'Chuyên Apple', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'jcid drawings jc intelligent so do iphone ipad'],
        ['name' => 'ZXW Tool', 'cat' => 'schematic', 'href' => 'https://thuetaikhoan.com.vn/ghep-so-do-zxw', 'external' => true, 'img' => 'images/services/zxw.webp', 'alt' => 'Ghép sơ đồ ZXW Tool Online', 'desc' => 'Dò mạch iPhone & Android chuẩn', 'badge' => 'Sơ đồ mạch', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'zxw tool online do mach so do'],
        ['name' => 'Orion', 'cat' => 'schematic', 'href' => 'https://thuetaikhoan.com.vn/active-so-do-orion', 'external' => true, 'img' => 'images/services/orion.webp', 'alt' => 'Kích hoạt sơ đồ Orion Schematics', 'desc' => 'iPhone & Android • Tự kích hoạt', 'badge' => 'Tự kích hoạt', 'bclass' => 'emerald', 'flagship' => false, 'kw' => 'orion schematics active so do'],
        ['name' => 'DZKJ', 'cat' => 'schematic', 'href' => 'https://thuetaikhoan.com.vn/ghep-so-do-dzkj', 'external' => true, 'img' => 'images/services/dzkj.webp', 'alt' => 'Ghép sơ đồ DZKJ Schematics', 'desc' => 'Sơ đồ sửa chữa 1–3 máy tính', 'badge' => 'Sơ đồ mạch', 'bclass' => 'slate', 'flagship' => false, 'kw' => 'dzkj schematics phonerepair ghep so do'],
    ];
@endphp

@if(session('error'))
<div class="ut-container" style="padding-top: 14px;">
    <div style="padding: 12px 16px; border-radius: 12px; background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; font-size: 13.5px; font-weight: 600;">
        {{ session('error') }}
    </div>
</div>
@endif

{{-- ===== 1. HERO BENTO GRID (EXACT DIENTHOAILAPTOP.VN 7-COL WHITE + 5-COL 2-STACK BENTO) ===== --}}
<section class="ut-hero-band" id="hero">
    <div class="ut-container">
        <div class="ut-hero-combo">
            {{-- MAIN HERO BENTO CARD (7 COLS — Crisp White Surface, Large Editorial Inter 700, 4 Trust Pillars) --}}
            <div class="ut-main-bento">
                <div class="ut-main-bento-glow"></div>

                <div class="ut-main-bento-top">
                    <div class="ut-trust-pill">
                        <span class="ut-trust-dot"></span>
                        <span>Hệ thống cấp tài khoản tự động 24/7 · Sẵn sàng <strong class="mono-num">{{ $availableCount }}</strong> slot trống</span>
                    </div>

                    <h1 class="ut-hero-h1">
                        Thuê tài khoản UnlockTool bản quyền &amp;
                        <span class="ut-text-brand">Nhận ngay sau 10 giây — Từ <span class="mono-num">{{ $minPriceDisplay }}</span></span>
                    </h1>

                    <p class="ut-hero-lead">
                        Mở khóa FRP, Bootloader, xóa MiCloud, Off FMI cho <strong>Samsung, Xiaomi, OPPO, Vivo, iPhone</strong> không cần mua Box. Chọn nhanh gói thuê bên dưới, <strong class="hl">quét mã VietQR nhận User/Pass ngay trên màn hình</strong>.
                    </p>

                    @if($quickPrices->isNotEmpty())
                        <form method="post" action="{{ route('checkout.show') }}" id="heroQuickRentForm" class="ut-quick-rent-bar">
                            @csrf
                            <input type="hidden" name="price_id" id="heroQuickPriceId" value="{{ $firstQuickPrice->id }}">
                            <div class="ut-pkg-list">
                                @foreach($quickPrices as $qIdx => $qp)
                                    @php
                                        $qpLabel = \App\Helpers\OrderHelper::displayPackageName((int) $qp->hours);
                                        $qpEffective = (int) ($qp->effective_price ?? $qp->price);
                                        $qpFormatted = number_format($qpEffective, 0, ',', '.') . 'đ';
                                    @endphp
                                    <button type="button"
                                            class="ut-pkg-pill {{ $qIdx === 0 ? 'active' : '' }}"
                                            data-price-id="{{ $qp->id }}"
                                            data-formatted="{{ $qpFormatted }}">
                                        <span class="ut-pkg-dur">{{ ucfirst($qpLabel) }}</span>
                                        <span class="ut-pkg-amt mono-num">{{ $qpFormatted }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <div class="ut-hero-cta-row">
                                <button type="submit" class="ut-btn-brand-glow" id="heroQuickRentBtn">
                                    <span id="heroQuickRentLabel">Thuê Ngay ({{ $minPriceDisplay }})</span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                </button>

                                <a href="#bang-tai-khoan" class="ut-btn-ghost-outline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><rect x="3" y="4" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M3 10h18"/></svg>
                                    <span>Chọn slot trực tiếp</span>
                                </a>

                                @if($pricesList->count() > 4)
                                    <button type="button" class="ut-link-more-pkgs" data-toggle="modal" data-target="#rentModal">
                                        Xem đủ {{ $pricesList->count() }} gói thuê →
                                    </button>
                                @endif
                            </div>
                        </form>
                    @else
                        <div class="ut-hero-cta-row">
                            <a href="#bang-tai-khoan" class="ut-btn-brand-glow">
                                <span>Xem bảng tài khoản UnlockTool</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </a>
                        </div>
                    @endif
                </div>

                {{-- 4 Trust Pillars inside Main Hero Card (exact dienthoailaptop.vn bottom grid) --}}
                <div class="ut-hero-pillars">
                    <div class="ut-pillar">
                        <div class="ut-pillar-ico emerald">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <div class="ut-pillar-title">Tự động 100%</div>
                            <div class="ut-pillar-sub">Nhận acc sau 10 giây</div>
                        </div>
                    </div>
                    <div class="ut-pillar">
                        <div class="ut-pillar-ico amber">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <div class="ut-pillar-title">Giá chỉ từ 8.000đ</div>
                            <div class="ut-pillar-sub">Đủ gói 6h – 30 ngày</div>
                        </div>
                    </div>
                    <div class="ut-pillar">
                        <div class="ut-pillar-ico blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <div class="ut-pillar-title">Tài khoản sạch</div>
                            <div class="ut-pillar-sub">Ưu tiên nghỉ đủ 6h</div>
                        </div>
                    </div>
                    <div class="ut-pillar">
                        <div class="ut-pillar-ico rose">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </div>
                        <div>
                            <div class="ut-pillar-title">6.500+ đơn hàng</div>
                            <div class="ut-pillar-sub">Bảo hành đổi slot lỗi</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT STACKED BENTO CARDS (5 COLS — 2 Wide Cards: Soft Warm Tint Top + Deep Slate-950 Tech Bottom) --}}
            <div class="ut-side-bento-stack">
                {{-- Top Side Bento: Mở Khóa iCloud / Off FMI & Dịch Vụ Server --}}
                <div class="ut-side-bento-light">
                    <svg class="ut-bento-watermark-light" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <rect x="14" y="26" width="68" height="46" rx="5"/>
                        <path stroke-linecap="round" d="M6 76h84"/>
                        <rect x="74" y="36" width="32" height="58" rx="6" fill="white" fill-opacity="0.6"/>
                        <path stroke-linecap="round" d="M87 42h6M86 87h8"/>
                    </svg>

                    <div class="ut-side-bento-content">
                        <div class="ut-side-bento-badges">
                            <span class="ut-bento-pill-brand">Dịch vụ Server &amp; Kỹ thuật</span>
                            <span class="ut-bento-pill-emerald">Hỗ trợ trực tiếp 24/7</span>
                        </div>
                        <h2 class="ut-side-bento-title">Mở Khóa iCloud / Off FMI &amp; Hỗ Trợ Từ Xa</h2>
                        <p class="ut-side-bento-desc">
                            Bypass Hello, Off FMI chính hãng, kỹ thuật viên mở khóa trực tiếp qua UltraViewer, tra cứu IMEI/GSX &amp; nạp Credits đại lý.
                        </p>
                        <div class="ut-bento-chip-row">
                            <a href="https://thuetaikhoan.com.vn/off-icloud" target="_blank" rel="noopener" class="ut-bento-chip">Off iCloud / FMI</a>
                            <a href="https://thuetaikhoan.com.vn/ho-tro-mo-khoa" target="_blank" rel="noopener" class="ut-bento-chip">Mở khóa từ xa</a>
                            <a href="https://thuetaikhoan.com.vn/check-imei" target="_blank" rel="noopener" class="ut-bento-chip">Check IMEI 5s</a>
                            <a href="https://thuetaikhoan.com.vn/ord-services" target="_blank" rel="noopener" class="ut-bento-chip">Nạp Credits</a>
                        </div>
                    </div>

                    <a href="https://thuetaikhoan.com.vn/ord-services" target="_blank" rel="noopener" class="ut-side-bento-foot-light">
                        <span>Xem bảng giá dịch vụ mở khóa server</span>
                        <span class="ut-circle-arrow light">→</span>
                    </a>
                </div>

                {{-- Bottom Side Bento: Deep Tech Slate-950 Card (Ghép Sơ Đồ Mainboard) --}}
                <a href="https://thuetaikhoan.com.vn/ghep-so-do-borneo" target="_blank" rel="noopener" class="ut-side-bento-dark">
                    <div class="ut-dark-orb"></div>
                    <svg class="ut-bento-watermark-dark" viewBox="0 0 120 60" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 34h26l10-20 14 36 12-26 9 10h41"/>
                    </svg>

                    <div class="ut-side-bento-content">
                        <div class="ut-side-bento-badges">
                            <span class="ut-bento-pill-dark-live">
                                <span class="ut-eco-pulse"></span>
                                <span>Sơ đồ mạch phần cứng</span>
                            </span>
                            <span class="ut-bento-dark-meta">Tiết kiệm đến 65%</span>
                        </div>
                        <h2 class="ut-side-bento-title-dark">Ghép Sơ Đồ Borneo, JCID, ZXW &amp; Orion</h2>
                        <p class="ut-side-bento-desc-dark">
                            Tra cứu Bitmap, đường mạch mainboard iPhone, iPad, Samsung, Android hơn 15.000+ model — kích hoạt tự động cho kỹ thuật viên.
                        </p>
                    </div>

                    <div class="ut-side-bento-foot-dark">
                        <span>Xem gói ghép sơ đồ mainboard ngay</span>
                        <span class="ut-circle-arrow dark">→</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ===== 2. FULL 27-SERVICE STOREFRONT GRID (CLEAN EDITORIAL CARDS + INLINE TABS) ===== --}}
<section class="ut-services-band" id="dich-vu">
    <div class="ut-container">
        <div class="ut-services-head">
            <div>
                <span class="ut-eyebrow">Hệ sinh thái công cụ phần mềm &amp; phần cứng</span>
                <h2 class="ut-section-h2">Kho dịch vụ Tool GSM &amp; Sơ đồ mạch (<span id="serviceVisibleCount" class="mono-num">{{ count($storeServices) }}</span>)</h2>
            </div>

            <div class="ut-filter-tabs" id="storeCategoryPills" role="tablist" aria-label="Nhóm dịch vụ">
                <button type="button" class="ut-cat-pill active" data-filter="all">Tất cả (27)</button>
                <button type="button" class="ut-cat-pill" data-filter="multi">Đa năng (6)</button>
                <button type="button" class="ut-cat-pill" data-filter="samsung">Samsung · MDM (6)</button>
                <button type="button" class="ut-cat-pill" data-filter="frp">FRP · Xiaomi (10)</button>
                <button type="button" class="ut-cat-pill" data-filter="schematic">Sơ đồ mạch (5)</button>
            </div>
        </div>

        <div class="ut-mobile-store-search">
            <input type="search" id="mobileStoreFilterInput" placeholder="Lọc nhanh 27 công cụ: Samsung, FRP, MDM, Borneo...">
        </div>

        <div class="ut-service-grid" id="serviceStoreGrid">
            @foreach($storeServices as $svc)
                <a class="ut-svc-card {{ $svc['flagship'] ? 'is-flagship' : '' }}"
                   href="{{ $svc['href'] }}"
                   @if($svc['external']) target="_blank" rel="noopener" @endif
                   data-cat="{{ $svc['cat'] }}"
                   data-search="{{ $svc['name'] }} {{ $svc['desc'] }} {{ $svc['kw'] }}">
                    <div class="ut-svc-icon">
                        <img src="{{ asset($svc['img']) }}" alt="{{ $svc['alt'] }}" loading="lazy" decoding="async" width="42" height="42">
                    </div>
                    <div class="ut-svc-body">
                        <div class="ut-svc-name">{{ $svc['name'] }}</div>
                        <div class="ut-svc-desc">{{ $svc['desc'] }}</div>
                        <span class="ut-svc-badge {{ $svc['bclass'] }}">{{ $svc['badge'] }}</span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="ut-empty-filter" id="serviceEmptyFilter">
            Không tìm thấy công cụ khớp từ khóa trong danh sách nhanh — bạn có thể nhấn Enter trên ô tìm kiếm để tra cứu toàn bộ dịch vụ server.
        </div>
    </div>
</section>

{{-- ===== 3. LIVE UNLOCKTOOL ACCOUNTS TABLE (CLEAN ROUNDED-3XL DIENTHOAILAPTOP STYLE) ===== --}}
<section class="ut-accounts-band" id="bang-tai-khoan">
    <div class="ut-container">
        <div class="ut-section-head-row">
            <div>
                <span class="ut-eyebrow">Niêm yết công khai · Cấp tài khoản tự động 24/7</span>
                <h2 class="ut-section-h2">Bảng tài khoản UnlockTool — Thuê ngay</h2>
            </div>
            <p class="ut-section-meta">
                Hiện có <strong class="mono-num" style="color:var(--success);">{{ $availableCount }}</strong> slot <strong>Chờ thuê</strong> sẵn sàng kích hoạt ngay
            </p>
        </div>

        <div class="ut-accounts-card" id="account-table">
            <div class="ut-accounts-header">
                <div class="ut-accounts-title-group">
                    <p>Chọn dòng có trạng thái <strong>Chờ thuê</strong> và nhấn <strong>Thuê ngay</strong>, hoặc bấm nút chọn gói nhanh để hệ thống tự gán slot sạch nhất.</p>
                </div>
                <div class="ut-accounts-controls">
                    <label class="ut-avail-toggle" for="filterAvailableOnly">
                        <input type="checkbox" id="filterAvailableOnly">
                        <span>Chỉ hiện tài khoản Chờ thuê</span>
                    </label>
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#rentModal">
                        Chọn gói &amp; thuê nhanh →
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table text-center">
                    <thead>
                        <tr>
                            <th>Slot</th>
                            <th>Phần mềm</th>
                            <th>Thao tác</th>
                            <th>Trạng thái</th>
                            <th>Tài khoản</th>
                            <th>Mật khẩu</th>
                            <th>Thời gian còn lại</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($accounts as $row)
                        @php
                            $timeInfo = null;
                            $isExpired = false;
                            $isRowRentable = $row->is_available
                                && empty($row->note)
                                && (empty($row->cooldown_until) || \Carbon\Carbon::parse($row->cooldown_until)->isPast());
                            if(!$isRowRentable && !empty($row->active_expires_at)) {
                                $expiresAt = \Carbon\Carbon::parse($row->active_expires_at);
                                $isExpired = $expiresAt->isPast();
                                $timeInfo = [
                                    'expired' => $isExpired,
                                    'timestamp' => $expiresAt->timestamp,
                                    'text' => $isExpired ? 'Đang xử lý...' : $expiresAt->diffForHumans()
                                ];
                            }
                        @endphp
                        <tr data-rentable="{{ $isRowRentable ? '1' : '0' }}">
                            <td>#{{ $row->id }}</td>
                            <td>{{ $row->type ?? 'UnlockTool' }}</td>
                            <td>
                                @if($isRowRentable)
                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#rentModal" data-account-id="{{ $row->id }}">Thuê ngay</button>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled>Đang thuê</button>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $isRowRentable ? 'success' : 'danger' }}">
                                    {{ $isRowRentable ? 'Chờ thuê' : 'Đang thuê' }}
                                </span>
                            </td>
                            <td>{{ \App\Helpers\OrderHelper::mask($row->username) }}</td>
                            <td>{{ $isExpired ? str_repeat('*', strlen($row->password)) : \App\Helpers\OrderHelper::mask($row->password) }}</td>
                            <td>
                                @if($isRowRentable)
                                    <span class="text-success" style="font-weight:700;">Sẵn sàng</span>
                                @elseif($timeInfo && !$timeInfo['expired'])
                                    <span data-expire="{{ $timeInfo['timestamp'] }}">{{ $timeInfo['text'] }}</span>
                                @elseif($timeInfo && $timeInfo['expired'])
                                    <span class="text-success" data-waiting="{{ $timeInfo['timestamp'] }}">Đang đổi pass...</span>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Đang cập nhật danh sách tài khoản...</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-pagination" id="tablePagination">
                <button type="button" class="page-btn page-prev" id="pagePrev" title="Trang trước">‹</button>
                <div class="page-numbers" id="pageNumbers"></div>
                <button type="button" class="page-btn page-next" id="pageNext" title="Trang sau">›</button>
            </div>
        </div>
    </div>
</section>

{{-- ===== 4. QUY TRÌNH THUÊ 4 BƯỚC & DẢI LIÊN HỆ KỸ THUẬT (EXACT DIENTHOAILAPTOP SECTION 6) ===== --}}
<div class="ut-band-white">
<section class="seo-section" id="huong-dan">
    <div class="ut-center-head">
        <span class="ut-eyebrow">Minh bạch · Tự động 24/7</span>
        <h2 class="seo-section-title">Quy trình thuê tài khoản 4 bước</h2>
        <p class="seo-section-subtitle">Đối soát chuyển khoản VietQR tự động đối với tất cả ngân hàng nội địa Việt Nam &amp; ví MoMo</p>
    </div>

    <div class="ut-steps-4grid">
        <div class="ut-step-box">
            <div class="ut-step-box-top">
                <span class="ut-step-badge blue">Bước 01</span>
                <span class="ut-step-ghost mono-num">01</span>
            </div>
            <h3>Chọn gói giờ hoặc Slot</h3>
            <p>Chọn nhanh gói 6h – 30 ngày ngay đầu trang hoặc nhấn "Thuê ngay" tại dòng Chờ thuê bất kỳ.</p>
        </div>
        <div class="ut-step-box">
            <div class="ut-step-box-top">
                <span class="ut-step-badge indigo">Bước 02</span>
                <span class="ut-step-ghost mono-num">02</span>
            </div>
            <h3>Quét mã VietQR tự động</h3>
            <p>Mở ứng dụng Ngân hàng hoặc MoMo quét mã QR đã điền sẵn chính xác số tiền và nội dung đơn.</p>
        </div>
        <div class="ut-step-box">
            <div class="ut-step-box-top">
                <span class="ut-step-badge amber">Bước 03</span>
                <span class="ut-step-ghost mono-num">03</span>
            </div>
            <h3>Kích hoạt sau 10 giây</h3>
            <p>Hệ thống tự động nhận diện giao dịch mỗi 2 giây và chuyển thẳng tới màn hình thông tin tài khoản.</p>
        </div>
        <div class="ut-step-box">
            <div class="ut-step-box-top">
                <span class="ut-step-badge emerald">Bước 04</span>
                <span class="ut-step-ghost mono-num">04</span>
            </div>
            <h3>Đăng nhập &amp; Mở khóa</h3>
            <p>Sao chép Username &amp; Password đăng nhập vào UnlockTool trên máy tính và bắt đầu xử lý thiết bị.</p>
        </div>
    </div>

    {{-- Refined Brand Contact Strip (exact counterpart to dienthoailaptop.vn contact banner) --}}
    <div class="ut-contact-banner">
        <div>
            <h3>Cần hỗ trợ đổi slot kẹt PC hoặc xử lý ca khóa máy khó?</h3>
            <p>Đội ngũ kỹ thuật viên phần mềm trực hỗ trợ qua Zalo &amp; UltraViewer — <strong style="color:#fff;">Cấp lại tài khoản miễn phí nếu gặp lỗi đăng nhập.</strong></p>
        </div>
        <div class="ut-contact-banner-btns">
            <a href="https://zalo.me/0777333763" target="_blank" rel="noopener" class="ut-banner-btn-white mono-num">
                Zalo CSKH: 0777.333.763
            </a>
            <a href="https://zalo.me/0799161640" target="_blank" rel="noopener" class="ut-banner-btn-dark mono-num">
                Zalo KTV: 0799.161.640
            </a>
        </div>
    </div>
</section>
</div>

{{-- ===== 5. TẠI SAO CHỌN UNLOCKTOOL.US (CLEAN OUTLINE SVG ICONS) ===== --}}
<div class="ut-band-tinted">
<section class="seo-section" id="tai-sao-chon">
    <div class="ut-center-head">
        <span class="ut-eyebrow">Tiêu chuẩn kỹ thuật viên</span>
        <h2 class="seo-section-title">Tại sao thợ GSM chọn UnlockTool.us?</h2>
        <p class="seo-section-subtitle">6 cam kết vận hành giúp hàng nghìn cửa hàng điện thoại trên toàn quốc tiết kiệm chi phí bản quyền</p>
    </div>
    <div class="why-grid">
        <div class="why-card">
            <div class="why-icon speed">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div class="why-title">Nhận tài khoản sau 10 giây</div>
            <div class="why-desc">Hệ thống đối soát VietQR tự động 100%. Thanh toán xong hiển thị ngay User/Pass trên trình duyệt.</div>
        </div>
        <div class="why-card">
            <div class="why-icon price">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="why-title">Tối ưu chi phí theo ca máy</div>
            <div class="why-desc">Chỉ từ 8.000đ/6 giờ với đầy đủ gói 12h, 24h, 3 ngày, 7 ngày — không lo chôn vốn mua license năm.</div>
        </div>
        <div class="why-card">
            <div class="why-icon secure">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div class="why-title">Tài khoản sạch, đủ Cooldown</div>
            <div class="why-desc">Thuật toán tự động ưu tiên cấp slot đã nghỉ lâu nhất, giảm tối đa tình trạng báo kẹt PC 6 tiếng.</div>
        </div>
        <div class="why-card">
            <div class="why-icon auto">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3"/></svg>
            </div>
            <div class="why-title">Hoạt động xuyên đêm 24/7</div>
            <div class="why-desc">Thuê bất cứ lúc nào kể cả đêm khuya, Chủ Nhật hay ngày lễ mà không cần chờ nhân viên trực.</div>
        </div>
        <div class="why-card">
            <div class="why-icon support">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <div class="why-title">Kỹ thuật viên hỗ trợ trực tiếp</div>
            <div class="why-desc">Vận hành bởi đội ngũ thợ phần mềm GSM thực chiến, sẵn sàng hỗ trợ đổi slot hoặc xử lý từ xa.</div>
        </div>
        <div class="why-card">
            <div class="why-icon update">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            </div>
            <div class="why-title">Hệ sinh thái 27+ công cụ GSM</div>
            <div class="why-desc">Kết nối đầy đủ Samsung Tool, DFT Pro, Griffin, Chimera, Borneo, JCID và dịch vụ Off FMI iCloud.</div>
        </div>
    </div>
</section>
</div>

{{-- ===== TESTIMONIALS ===== --}}
<div class="ut-band-white">
<section class="seo-section" id="danh-gia">
    <div class="ut-center-head">
        <span class="ut-eyebrow" style="color:#D97706;">Uy tín tạo niềm tin</span>
        <h2 class="seo-section-title">Khách hàng đánh giá thực tế</h2>
        <p class="seo-section-subtitle">Phản hồi từ anh em thợ kỹ thuật và cửa hàng điện thoại đã sử dụng hệ thống</p>
    </div>
    <div class="testimonials-grid">
        <div class="testimonial-card"><div class="testimonial-stars">★★★★★</div><div class="testimonial-text">"Thanh toán xong là nhận tài khoản liền. <strong>Xóa FRP Samsung A54, A34 thành công</strong>. Giá 8K/6h quá tiết kiệm cho anh em thợ."</div><div class="testimonial-author"><div class="testimonial-avatar">MT</div><div><div class="testimonial-name">Anh Minh Tuấn</div><div class="testimonial-role">Kỹ thuật viên phần mềm</div></div></div></div>
        <div class="testimonial-card"><div class="testimonial-stars">★★★★★</div><div class="testimonial-text">"Hệ thống tự động 24/7 cực tiện. Nhận máy gấp lúc khuya, <strong>quét QR xong chưa tới 15 giây</strong> là có User/Pass đăng nhập làm luôn."</div><div class="testimonial-author"><div class="testimonial-avatar av-rose">TH</div><div><div class="testimonial-name">Anh Thanh Hải</div><div class="testimonial-role">Cửa hàng điện thoại — TP.HCM</div></div></div></div>
        <div class="testimonial-card"><div class="testimonial-stars">★★★★★</div><div class="testimonial-text">"Đã thử nhiều bên, chốt ở đây vì <strong>tài khoản sạch ít bị dính PC cũ</strong>, giao diện rõ ràng và cần thuê thêm Borneo hay DFT cũng có sẵn."</div><div class="testimonial-author"><div class="testimonial-avatar av-emerald">TL</div><div><div class="testimonial-name">Anh Thành Long</div><div class="testimonial-role">Cửa hàng điện thoại — Hà Nội</div></div></div></div>
    </div>
</section>
</div>

{{-- ===== PRICE COMPARISON ===== --}}
<div class="ut-band-tinted">
<section class="seo-section" id="so-sanh-gia">
    <div class="ut-center-head">
        <span class="ut-eyebrow">Bài toán chi phí</span>
        <h2 class="seo-section-title">Thuê UnlockTool tiết kiệm hơn mua đứt</h2>
        <p class="seo-section-subtitle">So sánh chi phí thực tế giữa thuê tài khoản theo ca máy và mua license cả năm</p>
    </div>
    <div class="price-table-wrap">
        <table class="price-compare-table">
            <thead>
                <tr>
                    <th>Hạng mục</th>
                    <th>Thuê tại UnlockTool.us</th>
                    <th>Mua License chính hãng</th>
                </tr>
            </thead>
            <tbody>
                <tr class="price-highlight">
                    <td><strong>Chi phí đầu tư</strong></td>
                    <td><span class="price-tag">Từ 8.000đ / 6 giờ</span></td>
                    <td><span class="price-tag-red">~1.150.000đ / năm</span></td>
                </tr>
                <tr>
                    <td><strong>Thời hạn sử dụng</strong></td>
                    <td>Linh hoạt: 6h, 12h, 24h, 3 ngày, 7 ngày</td>
                    <td>Cố định: 3 tháng / 6 tháng / 1 năm</td>
                </tr>
                <tr>
                    <td><strong>Tính năng phần mềm</strong></td>
                    <td>Đầy đủ 100% tính năng bản quyền</td>
                    <td>Đầy đủ 100% tính năng</td>
                </tr>
                <tr>
                    <td><strong>Yêu cầu Box / Dongle</strong></td>
                    <td>Không cần phần cứng</td>
                    <td>Không cần phần cứng</td>
                </tr>
                <tr>
                    <td><strong>Phiên bản cập nhật</strong></td>
                    <td>Luôn dùng bản mới nhất từ hãng</td>
                    <td>Luôn dùng bản mới nhất</td>
                </tr>
                <tr class="price-highlight">
                    <td><strong>Đối tượng tối ưu</strong></td>
                    <td><strong>Thợ làm theo kèo, cửa hàng vừa &amp; nhỏ</strong></td>
                    <td><strong>Trung tâm chuyên chạy phần mềm liên tục</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
</div>

{{-- ===== FAQ ===== --}}
<div class="ut-band-white">
<section class="seo-section" id="faq">
    <div class="ut-center-head">
        <span class="ut-eyebrow">Giải đáp thắc mắc</span>
        <h2 class="seo-section-title">Câu hỏi thường gặp</h2>
        <p class="seo-section-subtitle">Những lưu ý quan trọng trước và trong quá trình sử dụng tài khoản UnlockTool</p>
    </div>
    <div class="faq-container">
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>UnlockTool là gì?</span><svg class="faq-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div><div class="faq-answer">UnlockTool là phần mềm chuyên dụng dùng để mở khóa điện thoại, xóa FRP, bypass iCloud, xóa Mi Account. Hỗ trợ Samsung, Xiaomi, Oppo, Vivo, Realme, iPhone.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Thuê UnlockTool bao lâu nhận được tài khoản?</span><svg class="faq-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div><div class="faq-answer">Hệ thống tự động 24/7, nhận tài khoản ngay lập tức (10 đến 30 giây) ngay trên màn hình sau khi quét mã VietQR thành công.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Có thể đổi máy tính khi đang thuê không?</span><svg class="faq-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div><div class="faq-answer">Không. Máy chủ UnlockTool quy định mỗi tài khoản chỉ đổi PC sau mỗi 6 giờ. Bạn vui lòng đăng nhập đúng trên máy tính dùng để làm máy.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Thời gian thuê tính như thế nào?</span><svg class="faq-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div><div class="faq-answer">Thời gian tính real-time từ thời điểm hệ thống cấp tài khoản sau thanh toán và đếm ngược liên tục 24/7.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Thanh toán bằng hình thức nào?</span><svg class="faq-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div><div class="faq-answer">Hỗ trợ quét mã VietQR và chuyển khoản tất cả ngân hàng nội địa Việt Nam cũng như ví MoMo. Hệ thống đối soát tự động 24/7.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Cần chuẩn bị gì trước khi thuê?</span><svg class="faq-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div><div class="faq-answer">Bạn nên tải sẵn bộ cài UnlockTool mới nhất và cài đủ USB Driver (Samsung, Qualcomm 9008, MediaTek) trước khi bấm thuê để tận dụng tối đa thời gian gói.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>UnlockTool hỗ trợ những dòng máy nào?</span><svg class="faq-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div><div class="faq-answer">Samsung, Xiaomi/Redmi/POCO, Oppo, Vivo, Realme, Huawei, LG, Motorola, iPhone (Ramdisk bypass).</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Giá đại lý có không?</span><svg class="faq-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div><div class="faq-answer">Có. Liên hệ trực tiếp Zalo 0777 333 763 hoặc 0799 161 640 để nhận chính sách ưu đãi cho cửa hàng và đại lý.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Quên thông tin tài khoản vừa thuê thì làm sao?</span><svg class="faq-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div><div class="faq-answer">Bạn chỉ cần bấm nút "Tra cứu đơn" trên thanh Header và nhập mã đơn hàng (VD: DH...) hoặc nội dung chuyển khoản để mở lại trang thông tin tài khoản ngay lập tức.</div></div>
    </div>
</section>
</div>

{{-- ===== GIỚI THIỆU UNLOCKTOOL (SEO CONTENT) ===== --}}
<div class="ut-band-tinted">
<section class="seo-section" id="gioi-thieu">
    <div class="ut-center-head">
        <span class="ut-eyebrow">Tổng quan phần mềm</span>
        <h2 class="seo-section-title">UnlockTool là gì? Tại sao nên thuê thay vì mua?</h2>
        <p class="seo-section-subtitle">Tìm hiểu các dòng máy hỗ trợ và lợi ích kinh tế khi thuê tài khoản tự động tại UnlockTool.us</p>
    </div>
    <div class="ut-seo-prose-card">
        <h3>UnlockTool — Phần Mềm Mở Khóa Điện Thoại Chuyên Nghiệp</h3>
        <p><strong>UnlockTool</strong> là phần mềm mở khóa điện thoại hàng đầu thế giới, hỗ trợ xử lý hầu hết các tác vụ phần mềm trên smartphone hiện đại: <strong>xóa FRP (Factory Reset Protection)</strong> trên Samsung, Xiaomi, Oppo, Vivo; <strong>bypass iCloud</strong> trên iPhone; <strong>xóa Mi Account</strong> trên Xiaomi/Redmi/POCO; <strong>mở khóa Bootloader</strong>; và <strong>flash firmware</strong> cứu máy treo logo.</p>

        <h3>Tại Sao Nên Thuê UnlockTool Thay Vì Mua License?</h3>
        <p>License chính hãng UnlockTool có giá khoảng <strong>$46 USD/năm (~1.150.000đ)</strong>. Nếu cửa hàng của bạn chỉ thỉnh thoảng gặp máy khóa tài khoản, việc mua đứt cả năm sẽ tốn chi phí lớn. Khi thuê theo ca tại <strong>UnlockTool.us</strong>, bạn chỉ chi trả <strong>từ {{ $minPriceDisplay }} cho 6 giờ sử dụng</strong> với đầy đủ 100% tính năng chính hãng.</p>

        <h3>UnlockTool Hỗ Trợ Những Dòng Máy Nào?</h3>
        <ul>
            <li><strong>Samsung:</strong> Xóa FRP, xử lý Knox Guard, flash firmware Odin cho Galaxy A, S, M, Tab series.</li>
            <li><strong>Xiaomi / Redmi / POCO:</strong> Xóa Mi Account, FRP bypass, unlock bootloader, flash ROM MIUI &amp; HyperOS.</li>
            <li><strong>Oppo / Realme / OnePlus:</strong> Xóa mật khẩu màn hình, FRP Google Account qua BROM/EDL.</li>
            <li><strong>Vivo / Tecno / Infinix:</strong> FRP bypass, demo remove, nạp ROM cứu boot.</li>
            <li><strong>iPhone &amp; iPad:</strong> Bypass iCloud Ramdisk, Hello Screen &amp; Passcode cho các dòng chip hỗ trợ.</li>
        </ul>

        <div style="text-align:center;margin-top:20px;">
            <a href="#bang-tai-khoan" class="btn btn-primary" style="padding:11px 24px;font-size:14px;border-radius:12px;">
                Thuê UnlockTool Ngay — Từ {{ $minPriceDisplay }} →
            </a>
        </div>
    </div>
</section>
</div>

{{-- ===== TOPIC CLUSTER: CẨM NANG & HƯỚNG DẪN UNLOCKTOOL ===== --}}
<div class="ut-band-white">
<section class="seo-section" id="cam-nang-unlocktool">
    <div class="ut-center-head">
        <span class="ut-eyebrow" style="color:#059669;">Thư viện kỹ thuật GSM</span>
        <h2 class="seo-section-title">Cẩm nang &amp; hướng dẫn sử dụng UnlockTool</h2>
        <p class="seo-section-subtitle">Tài liệu thực chiến do đội ngũ kỹ thuật viên biên soạn — tải sẵn bộ cài và Driver trước khi thuê</p>
    </div>

    <div class="ut-cluster-grid">
        <a href="{{ url('/blog/tai-unlocktool') }}" class="ut-cluster-card">
            <span class="ut-cluster-step">Bước chuẩn bị 1</span>
            <h3>Tải UnlockTool Phiên Bản Mới Nhất Chính Thức</h3>
            <p>Link tải tốc độ cao từ máy chủ chính thức và hướng dẫn cấu hình Windows Defender an toàn.</p>
        </a>
        <a href="{{ url('/blog/cai-driver-unlocktool') }}" class="ut-cluster-card">
            <span class="ut-cluster-step">Bước chuẩn bị 2</span>
            <h3>Cài Đặt Full USB Driver Samsung, Qualcomm 9008, MTK</h3>
            <p>Trọn bộ Driver chuẩn cho EDL Mode, BROM MediaTek, Apple Ramdisk &amp; ADB Fastboot trên Windows 10/11.</p>
        </a>
        <a href="{{ url('/blog/unlocktool-full-guide') }}" class="ut-cluster-card">
            <span class="ut-cluster-step">Cẩm nang A–Z</span>
            <h3>Hướng Dẫn Sử Dụng UnlockTool Chi Tiết Từng Tab</h3>
            <p>Làm chủ các tab Samsung, Xiaomi, OPPO, Vivo, Apple và quy trình thao tác chuẩn cho kỹ thuật viên.</p>
        </a>
        <a href="{{ url('/blog/samsung-frp-full-model') }}" class="ut-cluster-card">
            <span class="ut-cluster-step">Samsung FRP</span>
            <h3>Xóa Tài Khoản Google (FRP) Samsung Full Model</h3>
            <p>Tổng hợp phương pháp xóa FRP Galaxy A, S, M Android 13–16 qua MTP, Odin, EDL và Test Point.</p>
        </a>
        <a href="{{ url('/blog/xiaomi-full-model') }}" class="ut-cluster-card">
            <span class="ut-cluster-step">Xiaomi / HyperOS</span>
            <h3>Xóa Mi Account &amp; FRP Xiaomi, Redmi, POCO</h3>
            <p>Hướng dẫn Sideload Mi Assistant, BROM và EDL cho MIUI / HyperOS chi tiết theo từng dòng chip.</p>
        </a>
        <a href="{{ url('/blog/loi-unlocktool') }}" class="ut-cluster-card">
            <span class="ut-cluster-step">Xử lý sự cố</span>
            <h3>Lỗi UnlockTool Thường Gặp &amp; Cách Khắc Phục</h3>
            <p>Cách xử lý lỗi Binded PC 6 tiếng, máy tính không nhận cổng COM 9008/BROM và lỗi kết nối máy chủ.</p>
        </a>
    </div>

    <div style="text-align:center;margin-top:24px;display:flex;justify-content:center;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('blog.index') }}" class="ut-nav-btn" style="height:40px;padding:0 18px;">Xem tất cả bài hướng dẫn →</a>
        <a href="{{ route('pages.about') }}" class="ut-support-btn" style="height:40px;padding:0 18px;text-decoration:none;">Đội ngũ kỹ thuật &amp; Chính sách bảo hành</a>
    </div>
</section>
</div>

{{-- ===== MODALS ===== --}}

{{-- History Modal --}}
<div class="modal fade" id="historyModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Lịch sử thuê tài khoản trên thiết bị này (30 ngày)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Đóng"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Mã đơn</th>
                                    <th>Gói thuê</th>
                                    <th>Số tiền</th>
                                    <th>Trạng thái</th>
                                    <th>Tài khoản</th>
                                    <th>Thời gian tạo</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($recentOrders as $i => $order)
                                <tr>
                                    <td class="mono-num">{{ $i + 1 }}</td>
                                    <td class="mono-num"><a href="{{ route('order.status', ['orderCode' => $order->tracking_code]) }}" style="font-weight:700;">{{ $order->tracking_code }}</a></td>
                                    <td>{{ \App\Helpers\OrderHelper::displayPackageName($order->hours) }}</td>
                                    <td class="mono-num">{{ \App\Helpers\OrderHelper::formatMoney($order->amount) }}</td>
                                    <td><span class="badge badge-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }}">{{ $order->status }}</span></td>
                                    <td class="mono-num">
                                        @if($order->account)
                                            @php
                                                $orderExpired = $order->expires_at && $order->expires_at->isPast();
                                                $canShowPw = !$order->account->is_available && !$order->account->password_changed && !$orderExpired;
                                            @endphp
                                            <strong>{{ $order->account->username }}</strong><br>
                                            @if($canShowPw)
                                                <small class="text-muted">{{ $order->account->password }}</small>
                                            @else
                                                <small class="text-danger">Đã hết hạn</small>
                                            @endif
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="mono-num">{{ $order->created_at }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center">Chưa ghi nhận đơn thuê nào từ địa chỉ mạng hiện tại trong 30 ngày qua. Bạn có thể tra cứu bằng Mã đơn trên thanh Header.</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Rent Modal --}}
<div class="modal fade" id="rentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content rent-modal">
            <div class="modal-header rent-modal-header">
                <div>
                    <h5 class="modal-title rent-modal-title">Chọn Gói Thời Gian Thuê</h5>
                    <p class="rent-modal-subtitle">Tài khoản: <strong id="rentModalAccountType">UNLOCKTOOL</strong> • Kích hoạt VietQR tự động 24/7</p>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Đóng"><span>&times;</span></button>
            </div>

            <div class="modal-body rent-modal-body">
                <form method="post" action="{{ route('checkout.show') }}" id="rentForm">
                    @csrf
                    <input type="hidden" name="account_id" id="account_id">
                    <input type="hidden" name="price_id" id="selected_price_id">
                    @foreach($pricesList as $index => $price)
                        @php
                            $hours = $price->hours;
                            if ($hours <= 6) { $badge = 'Giá tốt nhất'; $badgeClass = 'badge-trial'; }
                            elseif ($hours <= 12) { $badge = 'Phổ biến'; $badgeClass = 'badge-popular'; }
                            elseif ($hours <= 24) { $badge = 'Hot'; $badgeClass = 'badge-hot'; }
                            elseif ($hours <= 72) { $badge = 'Tiết kiệm'; $badgeClass = 'badge-promo'; }
                            elseif ($hours <= 168) { $badge = 'Chuyên sâu'; $badgeClass = 'badge-special'; }
                            else { $badge = 'Flash Sale'; $badgeClass = 'badge-flash'; }
                            $displayName = \App\Helpers\OrderHelper::displayPackageName($hours);
                            $effectivePrice = $price->effective_price ?? $price->price;
                            $displayPrice = \App\Helpers\OrderHelper::formatMoney($effectivePrice);
                            $isNight = $price->is_night ?? false;
                        @endphp
                        <label class="rent-package-option {{ $index === 0 ? 'selected' : '' }}" data-price-id="{{ $price->id }}">
                            <input type="radio" name="package_radio" {{ $index === 0 ? 'checked' : '' }}>
                            <div class="rent-package-info">
                                <div class="rent-package-badges">
                                    <span class="rent-badge {{ $badgeClass }}">{{ $badge }}</span>
                                    <span class="rent-duration-tag">{{ $displayName }}</span>
                                    @if($isNight)
                                        <span class="rent-badge badge-flash">Ưu đãi ban đêm</span>
                                    @endif
                                </div>
                                <div class="rent-package-name">UnlockTool — Gói {{ $displayName }}</div>
                                <div class="rent-package-time">Thời lượng sử dụng liên tục: {{ $hours }} giờ</div>
                            </div>
                            <div class="rent-package-price">
                                @if($isNight && $price->price != $effectivePrice)
                                    <div style="text-decoration: line-through; color: #94a3b8; font-size: 11.5px; font-weight: 500;">{{ \App\Helpers\OrderHelper::formatMoney($price->price) }}</div>
                                @endif
                                <strong>{{ $displayPrice }}</strong>
                            </div>
                        </label>
                    @endforeach
                </form>
            </div>
            <div class="modal-footer rent-modal-footer">
                <button type="button" class="btn rent-btn-cancel" data-dismiss="modal">Đóng</button>
                <button type="submit" class="btn rent-btn-confirm" form="rentForm" id="rentButton">Tiếp tục thanh toán →</button>
            </div>
        </div>
    </div>
</div>

@endsection
