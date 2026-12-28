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

{{-- ===== HERO BANNER ===== --}}
<section class="hero-banner" id="hero">
    <div class="hero-particles"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
    <div class="hero-content">
        <h1 class="hero-title">Thuê Tài Khoản <span class="hero-highlight">UnlockTool</span> Giá Rẻ Từ 8K</h1>
        <p class="hero-subtitle">Chuyên cho thuê UnlockTool, Griffin, Samsung Tool — hỗ trợ FRP Bypass, xóa Mi Account, mở khóa mạng. Hệ thống tự động, nhận tài khoản ngay 30 giây sau thanh toán!</p>
        <form class="hero-search" action="https://thuetaikhoan.com.vn/ord-services" method="GET" id="heroSearchForm" target="_blank">
            <input type="text" name="q" id="heroSearchInput" placeholder="Tìm kiếm: Unlocktool, FRP Bypass, Griffin, Credits, Sơ đồ mạch..." class="hero-search-input">
            <button type="submit" id="heroSearchBtn" class="hero-search-btn">Tìm kiếm</button>
        </form>
        <div class="hero-tags">
            <span class="hero-tags-label">Phổ biến:</span>
            <a href="/#account-table" class="hero-tag">unlocktool</a>
            <a href="https://thuetaikhoan.com.vn/ord-services?q=griffin" target="_blank" class="hero-tag">griffin</a>
            <a href="https://thuetaikhoan.com.vn/ord-services?q=hfz" target="_blank" class="hero-tag">hfz</a>
            <a href="https://thuetaikhoan.com.vn/ord-services?q=samsung+tool" target="_blank" class="hero-tag">samsung tool</a>
            <a href="https://thuetaikhoan.com.vn/bypass-icloud" target="_blank" class="hero-tag">bypass icloud</a>
            <a href="https://thuetaikhoan.com.vn/ord-services?q=credits" target="_blank" class="hero-tag">credits</a>
            <a href="https://thuetaikhoan.com.vn/ord-services?cat=Mobile+Phone+Tools&subcat=Schematics+%2F+S%C6%A1+%C4%91%E1%BB%93" target="_blank" class="hero-tag">sơ đồ</a>
        </div>
        <div class="hero-cta-row">
            <a href="#" class="hero-cta-btn hero-cta-orange" style="font-size:15px;padding:13px 32px;animation:greenPulse 2s ease-in-out infinite;" data-toggle="modal" data-target="#rentModal" onclick="event.preventDefault();"><i class="fas fa-unlock-alt"></i> Thuê UnlockTool Ngay</a>
            <a href="https://thuetaikhoan.com.vn/check-imei" target="_blank" class="hero-cta-btn hero-cta-dark"><i class="fas fa-info-circle"></i> Check IMEI</a>
            <a href="https://thuetaikhoan.com.vn/ord-services" target="_blank" class="hero-cta-btn hero-cta-dark">Tất cả dịch vụ →</a>
        </div>
        <div class="hero-stats">
            <div class="hero-stat"><div class="hero-stat-number">6.500+</div><div class="hero-stat-label">ĐƠN HÀNG</div></div>
            <div class="hero-stat"><div class="hero-stat-number">99%</div><div class="hero-stat-label">HÀI LÒNG</div></div>
            <div class="hero-stat"><div class="hero-stat-number">10+</div><div class="hero-stat-label">DỊCH VỤ</div></div>
        </div>
    </div>
</section>

{{-- ===== SERVICE STRIP ===== --}}
<section class="service-strip" id="dich-vu">
    <div class="service-strip-inner">
        <a class="service-card" href="/#account-table"><div class="service-icon"><img src="{{ asset('images/services/unlocktool.webp') }}" alt="Thuê tài khoản UnlockTool giá rẻ" loading="lazy" decoding="async" width="68" height="68"></div><span>UnlockTool</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-vietmap" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/vietmap.webp') }}" alt="Thuê Vietmap Live Pro bản đồ" loading="lazy" decoding="async" width="68" height="68"></div><span>Vietmap Live</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-tsm" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/tsm.webp') }}" alt="Thuê TSM Tool bypass FRP" loading="lazy" decoding="async" width="68" height="68"></div><span>TSM Tool</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-amt" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/amt.webp') }}" alt="Thuê Android Multitool AMT" loading="lazy" decoding="async" width="68" height="68"></div><span>Android Multitool</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-dft" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/dft-pro.webp') }}" alt="Thuê DFT Pro unlock Samsung" loading="lazy" decoding="async" width="68" height="68"></div><span>DFT Pro</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-samsung-tool" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/samsung-tool.webp') }}" alt="Thuê Samsung Tool bypass KG Lock" loading="lazy" decoding="async" width="68" height="68"></div><span>Samsung Tool</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-eft-pro" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/eft-pro.webp') }}" alt="Thuê EFT Pro Dongle FRP bypass" loading="lazy" decoding="async" width="68" height="68"></div><span>EFT Pro</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-sigma-plus" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/sigma-plus.webp') }}" alt="Thuê Sigma Plus unlock điện thoại" loading="lazy" decoding="async" width="68" height="68"></div><span>Sigma Plus</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-chimera-tool" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/chimera.webp') }}" alt="Thuê Chimera Tool unlock điện thoại" loading="lazy" decoding="async" width="68" height="68"></div><span>Chimera</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-cheetah-tool" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/cheetah-tool.webp') }}" alt="Thuê Cheetah Tool unlock điện thoại" loading="lazy" decoding="async" width="68" height="68"></div><span>Cheetah Tool</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-androidwintool" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/androidwintool.webp') }}" alt="Thuê Android Win Tool GSM" loading="lazy" decoding="async" width="68" height="68"></div><span>Android Win Tool</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-kg-killer" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/kg-killer.webp') }}" alt="Thuê KG Killer xóa Knox Guard" loading="lazy" decoding="async" width="68" height="68"></div><span>KG Killer</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-griffin" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/griffin.webp') }}" alt="Thuê tài khoản Griffin Unlocker" loading="lazy" decoding="async" width="68" height="68"></div><span>Griffin</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-hydra-tool" target="_blank"><div class="service-icon"><img src="{{ asset('images/services/hydra-tool.webp') }}" alt="Thuê Hydra Tool unlock điện thoại" loading="lazy" decoding="async" width="68" height="68"></div><span>Hydra Tool</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-pandora-tool" target="_blank"><div class="service-icon"><img src="{{ asset('images/services/pandora-tool.webp') }}" alt="Thuê Pandora Tool Z3X MTK SPD" loading="lazy" decoding="async" width="68" height="68"></div><span>Pandora</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-z3x-samsung-tool" target="_blank"><div class="service-icon"><img src="{{ asset('images/services/z3x-samsung-tool.webp') }}" alt="Thuê Z3X Samsung Tool PRO" loading="lazy" decoding="async" width="68" height="68"></div><span>Z3X Samsung</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-octoplus-frp-tool" target="_blank"><div class="service-icon"><img src="{{ asset('images/services/octoplus.webp') }}" alt="Thuê Octoplus FRP Tool" loading="lazy" decoding="async" width="68" height="68"></div><span>Octoplus</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-tmt-pro" target="_blank"><div class="service-icon"><img src="{{ asset('images/services/tmt-pro.webp') }}" alt="Thuê TMT Pro Tool xóa FRP sửa IMEI" loading="lazy" decoding="async" width="68" height="68"></div><span>TMT Pro Tool</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-arabfrp-pro" target="_blank"><div class="service-icon"><img src="{{ asset('images/services/arabfrp.webp') }}" alt="Thuê ArabFRP Pro xóa FRP" loading="lazy" decoding="async" width="68" height="68"></div><span>ArabFRP</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-mdm-fixtool" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/mdm-fixtool.webp') }}" alt="Thuê MDM FixTool xóa KG gỡ MDM" loading="lazy" decoding="async" width="68" height="68"></div><span>MDM FixTool</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-cf-tool" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/cf-tool.webp') }}" alt="Thuê CF Tools xóa FRP Android" loading="lazy" decoding="async" width="68" height="68"></div><span>CF Tools</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/thue-tfm-pro" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/tfm-pro.webp') }}" alt="Thuê TFM Pro Tool xóa FRP flash firmware" loading="lazy" decoding="async" width="68" height="68"></div><span>TFM Pro Tool</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/cai-driver-tu-xa" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/cai-driver.webp') }}" alt="Nhận cài Driver điện thoại từ xa qua UltraViewer" loading="lazy" decoding="async" width="68" height="68"></div><span>Cài Driver</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/nhan-mo-khoa-tu-xa" target="_blank" rel="noopener"><div class="service-icon"><img src="{{ asset('images/services/mo-khoa-tu-xa.webp') }}" alt="Nhận mở khóa điện thoại từ xa qua UltraViewer" loading="lazy" decoding="async" width="68" height="68"></div><span>Mở Khóa Từ Xa</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/ghep-so-do-borneo" target="_blank"><div class="service-icon"><img src="{{ asset('images/services/borneo.webp') }}" alt="Ghép sơ đồ Borneo Schematics" loading="lazy" decoding="async" width="68" height="68"></div><span>Borneo</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/ghep-so-do-jc" target="_blank"><div class="service-icon"><img src="{{ asset('images/services/jcid.webp') }}" alt="Ghép sơ đồ JCID Drawings" loading="lazy" decoding="async" width="68" height="68"></div><span>JCID</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/ghep-so-do-zxw" target="_blank"><div class="service-icon"><img src="{{ asset('images/services/zxw.webp') }}" alt="Ghép sơ đồ ZXW Tool Online" loading="lazy" decoding="async" width="68" height="68"></div><span>ZXW Tool</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/active-so-do-orion" target="_blank"><div class="service-icon"><img src="{{ asset('images/services/orion.webp') }}" alt="Kích hoạt sơ đồ Orion Schematics" loading="lazy" decoding="async" width="68" height="68"></div><span>Orion</span></a>
        <a class="service-card" href="https://thuetaikhoan.com.vn/ghep-so-do-dzkj" target="_blank"><div class="service-icon"><img src="{{ asset('images/services/dzkj.webp') }}" alt="Ghép sơ đồ DZKJ Schematics" loading="lazy" decoding="async" width="68" height="68"></div><span>DZKJ</span></a>
    </div>
</section>

{{-- ===== ACCOUNTS TABLE ===== --}}
<section class="seo-section" id="bang-tai-khoan" style="padding-bottom:0;">
    <h2 class="seo-section-title">Bảng Tài Khoản UnlockTool — Thuê Ngay</h2>
    <p class="seo-section-subtitle">Chọn tài khoản có trạng thái "Chờ thuê" và nhấn nút <strong>Thuê ngay</strong> để bắt đầu. Hiện có <strong>{{ $availableCount }}</strong> tài khoản sẵn sàng.</p>
</section>
<div class="overlay" id="account-table">
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead>
                <tr><th>ID</th><th>Loại</th><th>Thuê</th><th>Trạng thái</th><th>Tài khoản</th><th>Mật khẩu</th><th>Thời gian còn lại</th></tr>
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
                            'text' => $isExpired ? '⏳ Đang xử lý...' : $expiresAt->diffForHumans()
                        ];
                    }
                @endphp
                <tr>
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->type ?? 'Unlocktool' }}</td>
                    <td>
                        @if($isRowRentable)
                            <button type="button" class="btn btn-primary btn-sm btn-blink" data-toggle="modal" data-target="#rentModal" data-account-id="{{ $row->id }}">Thuê ngay</button>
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
                            <span class="text-muted">—</span>
                        @elseif($timeInfo && !$timeInfo['expired'])
                            <span data-expire="{{ $timeInfo['timestamp'] }}">{{ $timeInfo['text'] }}</span>
                        @elseif($timeInfo && $timeInfo['expired'])
                            <span class="text-success" data-waiting="{{ $timeInfo['timestamp'] }}">⏳ Đang tính...</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Đang tải dữ liệu...</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-pagination" id="tablePagination">
        <button class="page-btn page-prev" id="pagePrev" title="Trang trước">‹</button>
        <div class="page-numbers" id="pageNumbers"></div>
        <button class="page-btn page-next" id="pageNext" title="Trang sau">›</button>
    </div>
</div>

{{-- ===== GUIDE + PAYMENT ===== --}}
<section class="seo-section" id="huong-dan">
    <div class="guide-payment-wrapper">
        <div class="guide-col">
            <h2 class="guide-col-title">Hướng dẫn thuê tài khoản</h2>
            <p class="guide-col-subtitle">Quy trình thuê tài khoản hoàn toàn tự động 24/7</p>
            <div class="timeline">
                <div class="timeline-item"><div class="timeline-dot blue"><i class="fas fa-list"></i></div><div class="timeline-content"><h4>Bước 1: Chọn tài khoản UnlockTool</h4><p>Chọn tài khoản còn trống trong bảng, nhấn "Thuê ngay".</p></div></div>
                <div class="timeline-item"><div class="timeline-dot orange"><i class="fas fa-shopping-cart"></i></div><div class="timeline-content"><h4>Bước 2: Chọn gói thuê</h4><p>Chọn gói thuê phù hợp: theo giờ, ngày, tuần.</p></div></div>
                <div class="timeline-item"><div class="timeline-dot green"><i class="fas fa-check-circle"></i></div><div class="timeline-content"><h4>Bước 3: Xác nhận đơn thuê</h4><p>Xác nhận thuê và kiểm tra thông tin thanh toán.</p></div></div>
                <div class="timeline-item"><div class="timeline-dot red"><i class="fas fa-credit-card"></i></div><div class="timeline-content"><h4>Bước 4: Thanh toán</h4><p>Quét mã QR hoặc chuyển khoản. Hệ thống tự động nhận diện giao dịch.</p></div></div>
                <div class="timeline-item"><div class="timeline-dot purple"><i class="fas fa-unlock-alt"></i></div><div class="timeline-content"><h4>Bước 5: Nhận tài khoản</h4><p>Hệ thống tự động hiển thị thông tin tài khoản sau khi thanh toán.</p></div></div>
            </div>
        </div>
        <div class="payment-col">
            <h2 class="guide-col-title">Phương thức thanh toán</h2>
            <p class="guide-col-subtitle">Chuyển khoản ngân hàng — tự động xác nhận</p>
            <div class="payment-brand"><div class="payment-brand-icon bank">🏦</div><div><div class="payment-brand-name">Ngân hàng</div><div class="payment-brand-desc">Chuyển khoản nội địa</div></div></div>
            <div class="payment-info-row"><span>Loại:</span><strong>Chuyển khoản ngân hàng</strong></div>
            <div class="payment-info-row"><span>Phương thức:</span><strong>Quét mã QR / CK thủ công</strong></div>
            <div class="payment-info-row"><span>Thời gian xử lý:</span><strong>Tức thì (QR) / 1-5 phút</strong></div>
            <div class="payment-note"><i class="fas fa-info-circle"></i> Hỗ trợ tất cả ngân hàng Việt Nam. Nội dung CK tự động.</div>
        </div>
    </div>
</section>

{{-- ===== WHY CHOOSE US ===== --}}
<section class="seo-section" id="tai-sao-chon">
    <h2 class="seo-section-title">Tại Sao Chọn UnlockTool.us?</h2>
    <p class="seo-section-subtitle">6 lý do hàng nghìn thợ sửa điện thoại tin dùng dịch vụ của chúng tôi</p>
    <div class="why-grid">
        <div class="why-card"><div class="why-icon speed"><i class="fas fa-bolt"></i></div><div class="why-title">Nhận Tài Khoản Siêu Nhanh</div><div class="why-desc">Hệ thống tự động 100%. Thanh toán xong 30 giây là có tài khoản.</div></div>
        <div class="why-card"><div class="why-icon price"><i class="fas fa-tags"></i></div><div class="why-title">Giá Thuê Cạnh Tranh</div><div class="why-desc">Chỉ từ 8.000đ/6 giờ với nhiều gói thời gian linh hoạt.</div></div>
        <div class="why-card"><div class="why-icon secure"><i class="fas fa-shield-alt"></i></div><div class="why-title">Tài Khoản Hoạt Động Ổn Định</div><div class="why-desc">Thông tin đăng nhập được cấp tự động theo thời hạn của gói thuê.</div></div>
        <div class="why-card"><div class="why-icon auto"><i class="fas fa-clock"></i></div><div class="why-title">Hệ Thống Tự Động 24/7</div><div class="why-desc">Thuê bất cứ lúc nào, kể cả 2h sáng. Không phụ thuộc admin.</div></div>
        <div class="why-card"><div class="why-icon support"><i class="fas fa-headset"></i></div><div class="why-title">Hỗ Trợ Kỹ Thuật Tận Tình</div><div class="why-desc">Đội ngũ kỹ thuật hỗ trợ qua Zalo mọi lúc.</div></div>
        <div class="why-card"><div class="why-icon update"><i class="fas fa-sync-alt"></i></div><div class="why-title">Cập Nhật Phiên Bản Mới Nhất</div><div class="why-desc">Luôn sử dụng UnlockTool version mới nhất từ hãng.</div></div>
    </div>
</section>

{{-- ===== TESTIMONIALS ===== --}}
<section class="seo-section" id="danh-gia">
    <h2 class="seo-section-title">Khách Hàng Nói Gì Về UnlockTool.us?</h2>
    <p class="seo-section-subtitle">Phản hồi từ khách hàng đã sử dụng dịch vụ thuê tài khoản</p>
    <div class="testimonials-grid">
        <div class="testimonial-card"><div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><div class="testimonial-text">"Thanh toán xong là nhận tài khoản liền. Xóa FRP Samsung A54, A34 thành công. Giá 8K/6h quá rẻ."</div><div class="testimonial-author"><div class="testimonial-avatar">MT</div><div><div class="testimonial-name">Minh Tuấn</div><div class="testimonial-role">Kỹ thuật viên phần mềm</div></div></div></div>
        <div class="testimonial-card"><div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><div class="testimonial-text">"Hệ thống tự động 24/7 tiện lợi. Thuê lúc 2h sáng, chuyển tiền xong 30 giây là có tài khoản."</div><div class="testimonial-author"><div class="testimonial-avatar">TH</div><div><div class="testimonial-name">Thanh Hải</div><div class="testimonial-role">Cửa hàng điện thoại (TP.HCM)</div></div></div></div>
        <div class="testimonial-card"><div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><div class="testimonial-text">"Đã thử 3-4 trang khác nhau, chốt ở đây vì giá rẻ nhất, hệ thống tự động, hỗ trợ nhanh."</div><div class="testimonial-author"><div class="testimonial-avatar">TL</div><div><div class="testimonial-name">Thành Long</div><div class="testimonial-role">Cửa hàng điện thoại (Hà Nội)</div></div></div></div>
        <div class="testimonial-card"><div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><div class="testimonial-text">"Là thợ sửa điện thoại, dùng trang này từ khi mới mở. Thuê hàng tuần, chưa gặp vấn đề gì."</div><div class="testimonial-author"><div class="testimonial-avatar">NT</div><div><div class="testimonial-name">Ngọc Trâm</div><div class="testimonial-role">Kỹ thuật viên (Đà Nẵng)</div></div></div></div>
        <div class="testimonial-card"><div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><div class="testimonial-text">"Nhờ UnlockTool.us mà nhận thêm dịch vụ xóa khóa cho khách. Thuê 8K, thu khách 100-200K."</div><div class="testimonial-author"><div class="testimonial-avatar">CM</div><div><div class="testimonial-name">Công Minh</div><div class="testimonial-role">Chủ cửa hàng (Cần Thơ)</div></div></div></div>
        <div class="testimonial-card"><div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><div class="testimonial-text">"Mình làm mobile ở quê, ít gặp máy khó nên mua tool năm rất phí. Dịch vụ này tiết kiệm nhiều."</div><div class="testimonial-author"><div class="testimonial-avatar">HM</div><div><div class="testimonial-name">Hoàng Mobile</div><div class="testimonial-role">Cửa hàng điện thoại (Nghệ An)</div></div></div></div>
    </div>
</section>

{{-- ===== PRICE COMPARISON ===== --}}
<section class="seo-section" id="so-sanh-gia">
    <h2 class="seo-section-title">Thuê UnlockTool Tiết Kiệm Hơn Mua</h2>
    <p class="seo-section-subtitle">So sánh chi phí giữa thuê tài khoản và mua license chính hãng</p>
    <div class="price-table-wrap">
        <table class="price-compare-table">
            <thead><tr><th>Hạng mục</th><th>Thuê tại UnlockTool.us</th><th>Mua License chính hãng</th></tr></thead>
            <tbody>
                <tr class="price-highlight"><td><strong>💰 Chi phí</strong></td><td><span class="price-tag">Từ 8.000đ (6 giờ)</span></td><td><span class="price-tag-red">~1.150.000đ/năm ($46 USD)</span></td></tr>
                <tr><td><strong>⏱️ Thời gian</strong></td><td>Linh hoạt: 6h, 12h, 24h, 3 ngày, 7 ngày</td><td>Cố định: 1 tháng / 1 năm</td></tr>
                <tr><td><strong>🔧 Tính năng</strong></td><td>Full tính năng (giống mua)</td><td>Full tính năng</td></tr>
                <tr><td><strong>📦 Dongle/Box</strong></td><td>Không cần</td><td>Không cần</td></tr>
                <tr><td><strong>🔄 Cập nhật</strong></td><td>Luôn version mới nhất</td><td>Luôn version mới nhất</td></tr>
                <tr class="price-highlight"><td><strong>📊 Phù hợp cho</strong></td><td><strong>Thợ làm ít, không cần tool cả tháng</strong></td><td><strong>Cửa hàng lớn, dùng hàng ngày</strong></td></tr>
            </tbody>
        </table>
    </div>
</section>

{{-- ===== FAQ ===== --}}
<section class="seo-section" id="faq">
    <h2 class="seo-section-title">Câu Hỏi Thường Gặp</h2>
    <p class="seo-section-subtitle">Giải đáp các thắc mắc phổ biến khi thuê tài khoản UnlockTool</p>
    <div class="faq-container">
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>UnlockTool là gì?</span><i class="fas fa-chevron-down"></i></div><div class="faq-answer">UnlockTool là phần mềm chuyên dụng dùng để mở khóa điện thoại, xóa FRP, bypass iCloud, xóa Mi Account. Hỗ trợ Samsung, Xiaomi, Oppo, Vivo, Realme, iPhone.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Thuê UnlockTool bao lâu nhận được tài khoản?</span><i class="fas fa-chevron-down"></i></div><div class="faq-answer">Hệ thống tự động 24/7, nhận tài khoản ngay lập tức (30 giây đến 1 phút).</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Có thể đổi máy tính khi đang thuê không?</span><i class="fas fa-chevron-down"></i></div><div class="faq-answer">Không. UnlockTool quy định đổi PC sau mỗi 6 giờ.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Thời gian thuê tính như thế nào?</span><i class="fas fa-chevron-down"></i></div><div class="faq-answer">Tính real-time từ lúc nhận tài khoản. Đếm ngược liên tục 24/7.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Thanh toán bằng hình thức nào?</span><i class="fas fa-chevron-down"></i></div><div class="faq-answer">Chuyển khoản tất cả ngân hàng. Hệ thống xác nhận tự động.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Cần chuẩn bị gì trước khi thuê?</span><i class="fas fa-chevron-down"></i></div><div class="faq-answer">Tải sẵn phần mềm UnlockTool, cài Driver cho dòng máy cần làm.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>UnlockTool hỗ trợ những dòng máy nào?</span><i class="fas fa-chevron-down"></i></div><div class="faq-answer">Samsung, Xiaomi/Redmi/POCO, Oppo, Vivo, Realme, Huawei, LG, Motorola, iPhone.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Giá đại lý có không?</span><i class="fas fa-chevron-down"></i></div><div class="faq-answer">Có. Liên hệ Zalo để nhận giá đại lý tốt nhất.</div></div>
        <div class="faq-item"><div class="faq-question" onclick="this.parentElement.classList.toggle('active')"><span>Quên thông tin tài khoản thì sao?</span><i class="fas fa-chevron-down"></i></div><div class="faq-answer">Tra cứu lại bằng mã đơn hoặc nội dung chuyển khoản trên website, hoặc liên hệ Zalo.</div></div>
    </div>
</section>

{{-- ===== GIỚI THIỆU UNLOCKTOOL (SEO CONTENT) ===== --}}
<section class="seo-section" id="gioi-thieu">
    <h2 class="seo-section-title">UnlockTool Là Gì? Tại Sao Nên Thuê Thay Vì Mua?</h2>
    <p class="seo-section-subtitle">Tìm hiểu về phần mềm UnlockTool và lợi ích khi thuê tài khoản tại UnlockTool.us</p>
    <div class="seo-content-block" style="max-width:900px;margin:0 auto;line-height:1.85;color:#475569;font-size:15px;">
        <h3 style="font-size:1.15rem;font-weight:700;color:#1e293b;margin-bottom:10px;">UnlockTool — Phần Mềm Mở Khóa Điện Thoại Chuyên Nghiệp</h3>
        <p style="margin-bottom:16px;"><strong>UnlockTool</strong> là phần mềm mở khóa điện thoại hàng đầu thế giới, được phát triển bởi đội ngũ chuyên gia bảo mật di động. Phần mềm hỗ trợ xử lý hầu hết các vấn đề về khóa trên smartphone hiện đại: <strong>xóa FRP (Factory Reset Protection)</strong> trên Samsung, Xiaomi, Oppo, Vivo; <strong>bypass iCloud</strong> trên iPhone; <strong>xóa Mi Account</strong> trên Xiaomi/Redmi/POCO; <strong>mở khóa mạng (unlock network)</strong>; và <strong>flash firmware</strong> cho nhiều dòng máy.</p>
        
        <h3 style="font-size:1.15rem;font-weight:700;color:#1e293b;margin-bottom:10px;">Tại Sao Nên Thuê UnlockTool Thay Vì Mua License?</h3>
        <p style="margin-bottom:16px;">License chính hãng UnlockTool có giá khoảng <strong>$46 USD/năm (~1.150.000đ)</strong>. Nếu bạn là thợ sửa điện thoại nhỏ lẻ, chỉ thỉnh thoảng cần mở khóa máy cho khách, việc mua license cả năm sẽ rất lãng phí. Với dịch vụ thuê tại <strong>UnlockTool.us</strong>, bạn chỉ trả <strong>từ 8.000đ cho 6 giờ sử dụng</strong> — tiết kiệm hơn <strong>99%</strong> so với mua license. Bạn được sử dụng <strong>full tính năng</strong> giống hệt bản mua, không bị cắt xén bất kỳ chức năng nào.</p>

        <h3 style="font-size:1.15rem;font-weight:700;color:#1e293b;margin-bottom:10px;">UnlockTool Hỗ Trợ Những Dòng Máy Nào?</h3>
        <p style="margin-bottom:16px;">UnlockTool hỗ trợ rất đa dạng các thương hiệu và dòng máy phổ biến tại Việt Nam:</p>
        <ul style="margin-bottom:16px;padding-left:20px;">
            <li style="margin-bottom:6px;"><strong>Samsung:</strong> Xóa FRP, bypass Knox Guard (KG Lock), flash firmware qua Odin. Hỗ trợ Galaxy A, S, M, Tab series.</li>
            <li style="margin-bottom:6px;"><strong>Xiaomi / Redmi / POCO:</strong> Xóa Mi Account, FRP bypass, unlock bootloader, flash ROM MIUI/HyperOS.</li>
            <li style="margin-bottom:6px;"><strong>Oppo / Realme / OnePlus:</strong> Xóa tài khoản Google, FRP bypass, pattern unlock.</li>
            <li style="margin-bottom:6px;"><strong>Vivo:</strong> FRP bypass, demo remove, flash firmware.</li>
            <li style="margin-bottom:6px;"><strong>iPhone (qua module bypass):</strong> Bypass iCloud, Hello Screen bypass cho các đời iPhone 7 đến iPhone X.</li>
            <li style="margin-bottom:6px;"><strong>Huawei, LG, Motorola:</strong> FRP bypass, unlock network, flash firmware.</li>
        </ul>

        <h3 style="font-size:1.15rem;font-weight:700;color:#1e293b;margin-bottom:10px;">Quy Trình Thuê Tại UnlockTool.us</h3>
        <p style="margin-bottom:16px;">Hệ thống của chúng tôi hoạt động <strong>hoàn toàn tự động 24/7</strong>. Bạn chỉ cần chọn tài khoản trống trong bảng, chọn gói thuê phù hợp, thanh toán qua chuyển khoản ngân hàng (quét QR), và nhận thông tin tài khoản <strong>ngay lập tức trong 30 giây</strong>. Không cần chờ admin xác nhận, không cần liên hệ qua Zalo. Thời gian thuê được tính real-time từ lúc nhận tài khoản và đếm ngược liên tục 24/7.</p>
        
        <p style="margin-bottom:0;text-align:center;">
            <a href="/#account-table" style="display:inline-flex;align-items:center;gap:8px;padding:12px 28px;background:linear-gradient(135deg,#43a047,#388e3c);color:#fff;border-radius:9999px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 4px 16px rgba(67,160,71,.3);transition:all .25s;"><i class="fas fa-unlock-alt"></i> Thuê UnlockTool Ngay — Từ 8.000đ</a>
        </p>
    </div>
</section>

{{-- ===== TOPIC CLUSTER: CẨM NANG & HƯỚNG DẪN UNLOCKTOOL (INTERNAL LINKING HUB) ===== --}}
<section class="seo-section" id="cam-nang-unlocktool" style="background:#f8fafc;border-top:1px solid #e2e8f0;">
    <h2 class="seo-section-title">Cẩm Nang &amp; Hướng Dẫn Sử Dụng UnlockTool Toàn Diện</h2>
    <p class="seo-section-subtitle">Tài liệu kỹ thuật thực chiến do đội ngũ kỹ thuật viên GSM biên soạn — cài đặt chuẩn trước khi thuê để làm máy nhanh nhất</p>

    <div style="max-width:1160px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;">
        <a href="{{ url('/blog/tai-unlocktool') }}" style="display:block;background:#fff;border:1px solid #e2e8f0;border-left:4px solid #2563eb;border-radius:12px;padding:18px 20px;text-decoration:none;box-shadow:0 2px 8px rgba(15,23,42,.04);">
            <div style="font-size:12px;font-weight:700;color:#2563eb;margin-bottom:6px;">📥 BƯỚC CHUẨN BỊ 1</div>
            <h3 style="font-size:1rem;font-weight:800;color:#0f172a;margin-bottom:6px;line-height:1.4;">Tải UnlockTool Phiên Bản Mới Nhất Chính Thức</h3>
            <p style="font-size:13.5px;color:#64748b;margin:0;line-height:1.55;">Link tải tốc độ cao từ máy chủ chính thức và cách tắt cảnh báo Windows Defender an toàn.</p>
        </a>
        <a href="{{ url('/blog/cai-driver-unlocktool') }}" style="display:block;background:#fff;border:1px solid #e2e8f0;border-left:4px solid #059669;border-radius:12px;padding:18px 20px;text-decoration:none;box-shadow:0 2px 8px rgba(15,23,42,.04);">
            <div style="font-size:12px;font-weight:700;color:#059669;margin-bottom:6px;">🔌 BƯỚC CHUẨN BỊ 2</div>
            <h3 style="font-size:1rem;font-weight:800;color:#0f172a;margin-bottom:6px;line-height:1.4;">Cài Đặt Full USB Driver Samsung, Qualcomm 9008, MTK</h3>
            <p style="font-size:13.5px;color:#64748b;margin:0;line-height:1.55;">Bộ Driver chuẩn cho EDL Mode, BROM MediaTek, Apple Ramdisk &amp; ADB Fastboot trên Windows 10/11.</p>
        </a>
        <a href="{{ url('/blog/unlocktool-full-guide') }}" style="display:block;background:#fff;border:1px solid #e2e8f0;border-left:4px solid #d97706;border-radius:12px;padding:18px 20px;text-decoration:none;box-shadow:0 2px 8px rgba(15,23,42,.04);">
            <div style="font-size:12px;font-weight:700;color:#d97706;margin-bottom:6px;">📘 CẨM NANG A–Z</div>
            <h3 style="font-size:1rem;font-weight:800;color:#0f172a;margin-bottom:6px;line-height:1.4;">Hướng Dẫn Sử Dụng UnlockTool Chi Tiết Từng Tab</h3>
            <p style="font-size:13.5px;color:#64748b;margin:0;line-height:1.55;">Làm chủ các tab Samsung, Xiaomi, OPPO, Vivo, Apple và quy trình thao tác chuẩn cho thợ mới.</p>
        </a>
        <a href="{{ url('/blog/samsung-frp-full-model') }}" style="display:block;background:#fff;border:1px solid #e2e8f0;border-left:4px solid #7c3aed;border-radius:12px;padding:18px 20px;text-decoration:none;box-shadow:0 2px 8px rgba(15,23,42,.04);">
            <div style="font-size:12px;font-weight:700;color:#7c3aed;margin-bottom:6px;">📱 SAMSUNG FRP</div>
            <h3 style="font-size:1rem;font-weight:800;color:#0f172a;margin-bottom:6px;line-height:1.4;">Xóa Tài Khoản Google (FRP) Samsung Full Model</h3>
            <p style="font-size:13.5px;color:#64748b;margin:0;line-height:1.55;">Tổng hợp phương pháp xóa FRP Galaxy A, S, M Android 13–15 qua MTP, Odin, EDL và Test Point.</p>
        </a>
        <a href="{{ url('/blog/xiaomi-full-model') }}" style="display:block;background:#fff;border:1px solid #e2e8f0;border-left:4px solid #ea580c;border-radius:12px;padding:18px 20px;text-decoration:none;box-shadow:0 2px 8px rgba(15,23,42,.04);">
            <div style="font-size:12px;font-weight:700;color:#ea580c;margin-bottom:6px;">🔓 XIAOMI / HYPEROS</div>
            <h3 style="font-size:1rem;font-weight:800;color:#0f172a;margin-bottom:6px;line-height:1.4;">Xóa Mi Account &amp; FRP Xiaomi, Redmi, POCO</h3>
            <p style="font-size:13.5px;color:#64748b;margin:0;line-height:1.55;">Hướng dẫn Sideload Mi Assistant, BROM và EDL cho MIUI / HyperOS chi tiết theo dòng chip.</p>
        </a>
        <a href="{{ url('/blog/loi-unlocktool') }}" style="display:block;background:#fff;border:1px solid #e2e8f0;border-left:4px solid #dc2626;border-radius:12px;padding:18px 20px;text-decoration:none;box-shadow:0 2px 8px rgba(15,23,42,.04);">
            <div style="font-size:12px;font-weight:700;color:#dc2626;margin-bottom:6px;">🛠️ XỬ LÝ SỰ CỐ</div>
            <h3 style="font-size:1rem;font-weight:800;color:#0f172a;margin-bottom:6px;line-height:1.4;">Lỗi UnlockTool Thường Gặp &amp; Cách Khắc Phục</h3>
            <p style="font-size:13.5px;color:#64748b;margin:0;line-height:1.55;">Cách xử lý lỗi Binded PC 6 tiếng, máy tính không nhận cổng COM 9008/BROM và lỗi kết nối server.</p>
        </a>
    </div>

    <div style="text-align:center;margin-top:24px;display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
        <a href="{{ route('blog.index') }}" style="display:inline-flex;align-items:center;gap:8px;padding:10px 22px;border-radius:999px;background:#fff;border:1.5px solid #cbd5e1;color:#0f172a;font-weight:700;font-size:13.5px;text-decoration:none;">📚 Xem tất cả bài hướng dẫn →</a>
        <a href="{{ route('pages.about') }}" style="display:inline-flex;align-items:center;gap:8px;padding:10px 22px;border-radius:999px;background:#eff6ff;border:1.5px solid #bfdbfe;color:#1d4ed8;font-weight:700;font-size:13.5px;text-decoration:none;">🛡️ Đội ngũ kỹ thuật &amp; Chính sách bảo hành</a>
    </div>
</section>

{{-- ===== MODALS ===== --}}

{{-- History Modal --}}
<div class="modal fade" id="historyModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 950px;">
        <div class="modal-content">
            <div class="modal-header bg-warning"><h5 class="modal-title">Lịch sử thuê tài khoản (30 ngày)</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button></div>
            <div class="modal-body">
                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead><tr><th>#</th><th>Mã đơn</th><th>Gói thuê</th><th>Giá</th><th>Trạng thái</th><th>Tài khoản</th><th>Thời gian</th></tr></thead>
                            <tbody>
                            @foreach($recentOrders as $i => $order)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $order->tracking_code }}</td>
                                    <td>{{ \App\Helpers\OrderHelper::displayPackageName($order->hours) }}</td>
                                    <td>{{ \App\Helpers\OrderHelper::formatMoney($order->amount) }}</td>
                                    <td><span class="badge badge-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }}">{{ $order->status }}</span></td>
                                    <td>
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
                                    <td>{{ $order->created_at }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center">Bạn chưa thuê tài khoản nào trong 30 ngày qua.</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Rent Modal --}}
<div class="modal fade" id="rentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content rent-modal">
            <div class="modal-header rent-modal-header">
                <div>
                    <h5 class="modal-title rent-modal-title">Chọn gói thuê</h5>
                    <p class="rent-modal-subtitle">Chọn gói thuê cho tài khoản: <strong id="rentModalAccountType">UnlockTool</strong></p>
                </div>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>

            <div class="modal-body rent-modal-body">
                <form method="post" action="{{ route('checkout.show') }}" id="rentForm">
                    @csrf
                    <input type="hidden" name="account_id" id="account_id">
                    <input type="hidden" name="price_id" id="selected_price_id">
                    @foreach($allPrices as $index => $price)
                        @php
                            $hours = $price->hours;
                            if ($hours <= 6) { $badge = 'Giá tốt nhất'; $badgeClass = 'badge-trial'; }
                            elseif ($hours <= 12) { $badge = 'Phổ biến'; $badgeClass = 'badge-popular'; }
                            elseif ($hours <= 24) { $badge = 'Hot'; $badgeClass = 'badge-hot'; }
                            elseif ($hours <= 72) { $badge = 'Khuyến mại'; $badgeClass = 'badge-promo'; }
                            elseif ($hours <= 168) { $badge = 'Đặc biệt'; $badgeClass = 'badge-special'; }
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
                                        <span class="rent-badge" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; font-size: 10px;">🌙 Giá đêm</span>
                                    @endif
                                </div>
                                <div class="rent-package-name">UnlockTool {{ $displayName }}</div>
                                <div class="rent-package-time">Thời hạn: {{ $hours }} giờ</div>
                            </div>
                            <div class="rent-package-price">
                                @if($isNight && $price->price != $effectivePrice)
                                    <div style="text-decoration: line-through; color: #94a3b8; font-size: 12px;">{{ \App\Helpers\OrderHelper::formatMoney($price->price) }}</div>
                                @endif
                                <strong>{{ $displayPrice }}</strong>
                            </div>
                        </label>
                    @endforeach
                </form>
            </div>
            <div class="modal-footer rent-modal-footer">
                <button type="button" class="btn rent-btn-cancel" data-dismiss="modal">Hủy</button>
                <button type="submit" class="btn rent-btn-confirm" form="rentForm" id="rentButton"><i class="fas fa-check-circle"></i> Xác nhận thuê</button>
            </div>
        </div>
    </div>
</div>

@endsection
