@extends('layouts.app')

@php
    $aboutCanonical = \App\Support\CanonicalUrl::to('/gioi-thieu');
    $homeCanonical = \App\Support\CanonicalUrl::to('/');
    $jsonLdFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

    $personEntities = array_map(function (array $p) use ($homeCanonical): array {
        return array_filter([
            '@type' => 'Person',
            '@id' => \App\Support\CanonicalUrl::to('/tac-gia/' . $p['slug']) . '#person',
            'name' => $p['name'],
            'jobTitle' => $p['job_title'],
            'description' => $p['short_bio'] ?? null,
            'url' => \App\Support\CanonicalUrl::to('/tac-gia/' . $p['slug']),
            'image' => asset(ltrim($p['avatar'], '/')),
            'sameAs' => !empty($p['facebook']) ? [$p['facebook']] : null,
            'worksFor' => ['@id' => rtrim($homeCanonical, '/') . '/#organization'],
        ]);
    }, $authors);

    $aboutSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'AboutPage',
        '@id' => $aboutCanonical . '#aboutpage',
        'url' => $aboutCanonical,
        'name' => 'Giới Thiệu UnlockTool.us – Hệ Thống Cho Thuê Tài Khoản UnlockTool Tự Động 24/7',
        'description' => 'Thông tin đội ngũ kỹ thuật viên GSM sáng lập UnlockTool.us, quy trình cấp tài khoản tự động 24/7, chính sách bảo hành đổi tài khoản kẹt PC và cam kết minh bạch.',
        'inLanguage' => 'vi',
        'mainEntity' => [
            '@type' => 'Organization',
            '@id' => rtrim($homeCanonical, '/') . '/#organization',
            'name' => 'UnlockTool.us',
            'url' => rtrim($homeCanonical, '/'),
            'logo' => asset('images/logo.jpg'),
            'founder' => $personEntities[0] ?? null,
            'employee' => $personEntities,
            'sameAs' => [
                'https://thuetaikhoan.com.vn',
                'https://zalo.me/0777333763',
                'https://zalo.me/0799161640',
            ],
        ],
    ];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => rtrim($homeCanonical, '/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Giới thiệu', 'item' => $aboutCanonical],
        ],
    ];
@endphp

@section('title', 'Giới Thiệu UnlockTool.us – Đội Ngũ Kỹ Thuật GSM & Bảo Hành 24/7')
@section('meta_description', 'UnlockTool.us là nền tảng cho thuê tài khoản UnlockTool tự động 24/7 do đội ngũ kỹ thuật viên GSM Trần Kế Khang & Thanh Tài vận hành. Cam kết giao acc 15 giây, bảo hành đổi acc kẹt PC miễn phí.')
@section('canonical_url', $aboutCanonical)

@section('schema')
<script type="application/ld+json">{!! json_encode($aboutSchema, $jsonLdFlags) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, $jsonLdFlags) !!}</script>
@endsection

@section('head')
<style>
.ab-hero {
    background:
        radial-gradient(circle at 10% 18%, rgba(37, 99, 235, 0.13) 0%, transparent 44%),
        radial-gradient(circle at 88% 20%, rgba(249, 115, 22, 0.11) 0%, transparent 42%),
        radial-gradient(circle at 75% 85%, rgba(124, 58, 237, 0.08) 0%, transparent 45%),
        linear-gradient(180deg, #EAF2FF 0%, #FFFFFF 65%, #F8FAFC 100%);
    border-bottom: 1px solid rgba(203, 213, 225, 0.85);
    color: var(--gray-900);
    padding: 38px 20px 34px;
    text-align: center;
}
.ab-hero-inner { max-width: 860px; margin: 0 auto; }
.ab-breadcrumb { font-size: 13px; color: var(--gray-500); margin-bottom: 12px; }
.ab-breadcrumb a { color: var(--primary); font-weight: 600; text-decoration: none; }
.ab-title { font-size: clamp(1.5rem, 3vw, 2.05rem); font-weight: 800; color: var(--gray-900); margin-bottom: 10px; line-height: 1.3; }
.ab-sub { font-size: 14.5px; color: var(--gray-600); line-height: 1.7; max-width: 720px; margin: 0 auto; }

.ab-wrap { max-width: 1120px; margin: 0 auto; padding: 40px 20px 64px; }
.ab-sec-title { font-size: 1.4rem; font-weight: 800; color: #0f172a; margin-bottom: 8px; }
.ab-sec-sub { font-size: 0.92rem; color: #64748b; margin-bottom: 24px; }

.ab-commit-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 18px;
    margin-bottom: 44px;
}
.ab-commit-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-top: 3px solid #2563eb;
    border-radius: 14px;
    padding: 22px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
}
.ab-commit-card h3 { font-size: 1rem; font-weight: 800; color: #0f172a; margin-bottom: 8px; }
.ab-commit-card p { font-size: 0.88rem; color: #475569; line-height: 1.65; margin: 0; }

.ab-team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 22px;
    margin-bottom: 44px;
}
.ab-member-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.ab-member-top { display: flex; align-items: center; gap: 14px; }
.ab-member-top img {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #dbeafe;
    flex-shrink: 0;
}
.ab-member-name { font-size: 1.08rem; font-weight: 800; color: #0f172a; margin: 0; }
.ab-member-name a { color: inherit; text-decoration: none; }
.ab-member-name a:hover { color: #2563eb; }
.ab-member-role { font-size: 0.8rem; font-weight: 700; color: #2563eb; margin-top: 2px; }
.ab-member-exp { font-size: 0.75rem; color: #64748b; margin-top: 2px; }
.ab-member-bio { font-size: 0.88rem; color: #334155; line-height: 1.68; margin: 0; }
.ab-tags { display: flex; flex-wrap: wrap; gap: 6px; }
.ab-tag {
    font-size: 0.74rem;
    font-weight: 600;
    background: #f1f5f9;
    color: #334155;
    padding: 4px 10px;
    border-radius: 999px;
}
.ab-member-links {
    display: flex;
    gap: 10px;
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid #f1f5f9;
    font-size: 0.82rem;
    font-weight: 700;
}
.ab-member-links a { color: #2563eb; text-decoration: none; }
.ab-member-links a:hover { text-decoration: underline; }

.ab-cta-box {
    background: linear-gradient(135deg, #1E3A8A, #2563EB);
    color: #fff;
    border-radius: 18px;
    padding: 32px 24px;
    text-align: center;
}
.ab-cta-box h2 { font-size: 1.35rem; font-weight: 800; color: #fff; margin-bottom: 8px; }
.ab-cta-box p { font-size: 0.92rem; color: #DBEAFE; margin-bottom: 20px; }
.ab-cta-btns { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }
.ab-cta-primary {
    background: var(--cta);
    color: #fff !important;
    padding: 11px 24px;
    border-radius: 11px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 6px 18px rgba(234, 88, 12, 0.35);
}
.ab-cta-secondary {
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.28);
    color: #fff !important;
    padding: 11px 22px;
    border-radius: 11px;
    font-weight: 700;
    text-decoration: none !important;
}
</style>
@endsection

@section('content')
<section class="ab-hero">
    <div class="ab-hero-inner">
        <div class="ab-breadcrumb">
            <a href="{{ url('/') }}">Trang chủ</a> › <span>Giới thiệu</span>
        </div>
        <h1 class="ab-title">Giới Thiệu UnlockTool.us — Nền Tảng Cho Thuê UnlockTool Tự Động 24/7</h1>
        <p class="ab-sub">
            Được sáng lập và vận hành trực tiếp bởi đội ngũ kỹ thuật viên sửa chữa điện thoại – GSM thực chiến tại Việt Nam,
            UnlockTool.us giúp cửa hàng và thợ kỹ thuật thuê tài khoản UnlockTool bản quyền tự động chỉ từ 8.000đ trong 15 giây.
        </p>
    </div>
</section>

<div class="ab-wrap">
    <h2 class="ab-sec-title">Cam Kết Vận Hành &amp; Bảo Hành Phiên Thuê</h2>
    <p class="ab-sec-sub">Quy chuẩn kỹ thuật đồng nhất cùng hệ sinh thái ThueTaiKhoan.com.vn với hơn 6.500+ đơn hàng thành công.</p>

    <div class="ab-commit-grid">
        <div class="ab-commit-card">
            <h3>⚡ Giao Tài Khoản Tự Động 15 Giây</h3>
            <p>Đối soát chuyển khoản VietQR tự động 24/7 kể cả 2h sáng và ngày lễ. Thanh toán xong màn hình tự chuyển sang hiển thị Username &amp; Password ngay lập tức.</p>
        </div>
        <div class="ab-commit-card">
            <h3>🛡️ Đổi Acc Kẹt PC (Binded PC) Miễn Phí</h3>
            <p>Hệ thống tự động ưu tiên cấp tài khoản đã nghỉ lâu nhất (&gt; 6 giờ). Nếu gặp sự cố kẹt PC từ phiên trước, kỹ thuật viên trực Zalo đổi tài khoản mới và bù đủ 100% giờ thuê.</p>
        </div>
        <div class="ab-commit-card">
            <h3>🔒 Không Thu Hồi Giữa Giờ Thuê</h3>
            <p>Mật khẩu được đồng bộ tự động sau khi kết thúc gói thuê, đảm bảo khách đang làm máy tuyệt đối không bị văng hay đổi mật khẩu giữa chừng.</p>
        </div>
        <div class="ab-commit-card">
            <h3>📚 Tài Liệu Kỹ Thuật Kiểm Chứng Thực Tế</h3>
            <p>Toàn bộ bài viết hướng dẫn xóa FRP, nạp ROM Odin/EDL/BROM và cài đặt USB Driver trên Blog đều do kỹ thuật viên GSM biên soạn từ ca máy thực tế.</p>
        </div>
    </div>

    <h2 class="ab-sec-title">Đội Ngũ Sáng Lập &amp; Kỹ Thuật Viên GSM</h2>
    <p class="ab-sec-sub">Những người trực tiếp kiểm duyệt nội dung kỹ thuật, vận hành máy chủ và hỗ trợ khách hàng mỗi ngày.</p>

    <div class="ab-team-grid">
        @foreach($authors as $member)
        <article class="ab-member-card">
            <div class="ab-member-top">
                <img src="{{ asset(ltrim($member['avatar'], '/')) }}" alt="{{ $member['name'] }} - {{ $member['job_title'] }}" width="64" height="64" loading="lazy">
                <div>
                    <h3 class="ab-member-name">
                        <a href="{{ route('pages.author', $member['slug']) }}">{{ $member['name'] }}</a>
                    </h3>
                    <div class="ab-member-role">{{ $member['job_title'] }}</div>
                    @if(!empty($member['experience']))
                        <div class="ab-member-exp">{{ $member['experience'] }}</div>
                    @endif
                </div>
            </div>
            <p class="ab-member-bio">{{ $member['bio'] }}</p>
            @if(!empty($member['specialties']))
            <div class="ab-tags">
                @foreach($member['specialties'] as $spec)
                    <span class="ab-tag">{{ $spec }}</span>
                @endforeach
            </div>
            @endif
            <div class="ab-member-links">
                <a href="{{ route('pages.author', $member['slug']) }}">📄 Hồ sơ &amp; bài viết</a>
                @if(!empty($member['facebook']))
                    <a href="{{ $member['facebook'] }}" target="_blank" rel="noopener nofollow">📘 Facebook cá nhân</a>
                @endif
                @if(!empty($member['zalo']))
                    <a href="https://zalo.me/{{ $member['zalo'] }}" target="_blank" rel="noopener">💬 Zalo {{ $member['zalo'] }}</a>
                @endif
            </div>
        </article>
        @endforeach
    </div>

    <div class="ab-cta-box">
        <h2>Sẵn sàng mở khóa máy ngay bây giờ?</h2>
        <p>Hiện đang có <strong>{{ $availableCount }}</strong> tài khoản UnlockTool bản quyền ở trạng thái Chờ thuê sẵn sàng cấp tự động.</p>
        <div class="ab-cta-btns">
            <a href="{{ url('/#account-table') }}" class="ab-cta-primary">🔓 Thuê UnlockTool Ngay (Từ 8K)</a>
            <a href="{{ url('/blog/tai-unlocktool') }}" class="ab-cta-secondary">📥 Tải UnlockTool &amp; Driver</a>
        </div>
    </div>
</div>
@endsection
