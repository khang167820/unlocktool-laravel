@extends('layouts.app')

@php
    $authorCanonical = \App\Support\CanonicalUrl::to('/tac-gia/' . $author['slug']);
    $homeCanonical = \App\Support\CanonicalUrl::to('/');
    $pageNum = $posts ? max(1, (int) $posts->currentPage()) : 1;
    $robotsMeta = $pageNum > 1 ? 'noindex, follow' : 'index, follow, max-image-preview:large';
    $jsonLdFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

    $profileSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfilePage',
        '@id' => $authorCanonical . '#profilepage',
        'url' => $authorCanonical,
        'name' => $author['name'] . ' – ' . $author['job_title'] . ' | UnlockTool.us',
        'inLanguage' => 'vi',
        'mainEntity' => array_filter([
            '@type' => 'Person',
            '@id' => $authorCanonical . '#person',
            'name' => $author['name'],
            'jobTitle' => $author['job_title'],
            'description' => $author['bio'] ?? $author['short_bio'] ?? null,
            'url' => $authorCanonical,
            'image' => asset(ltrim($author['avatar'], '/')),
            'sameAs' => !empty($author['facebook']) ? [$author['facebook']] : null,
            'knowsAbout' => $author['specialties'] ?? null,
            'worksFor' => [
                '@type' => 'Organization',
                '@id' => rtrim($homeCanonical, '/') . '/#organization',
                'name' => 'UnlockTool.us',
                'url' => rtrim($homeCanonical, '/'),
            ],
        ]),
    ];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => rtrim($homeCanonical, '/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Giới thiệu', 'item' => \App\Support\CanonicalUrl::to('/gioi-thieu')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $author['name'], 'item' => $authorCanonical],
        ],
    ];
@endphp

@section('title', $author['name'] . ' – ' . $author['job_title'] . ' | UnlockTool.us')
@section('meta_description', \Illuminate\Support\Str::limit($author['short_bio'] ?? $author['bio'], 158))
@section('canonical_url', $pageNum > 1 ? ($authorCanonical . '?page=' . $pageNum) : $authorCanonical)
@section('robots_meta', $robotsMeta)

@section('schema')
<script type="application/ld+json">{!! json_encode($profileSchema, $jsonLdFlags) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, $jsonLdFlags) !!}</script>
@endsection

@section('head')
<style>
.au-hero {
    background:
        radial-gradient(circle at 10% 18%, rgba(37, 99, 235, 0.13) 0%, transparent 44%),
        radial-gradient(circle at 88% 20%, rgba(249, 115, 22, 0.11) 0%, transparent 42%),
        radial-gradient(circle at 75% 85%, rgba(124, 58, 237, 0.08) 0%, transparent 45%),
        linear-gradient(180deg, #EAF2FF 0%, #FFFFFF 65%, #F8FAFC 100%);
    border-bottom: 1px solid rgba(203, 213, 225, 0.85);
    color: var(--gray-900);
    padding: 38px 20px;
}
.au-hero-inner {
    max-width: 980px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    gap: 24px;
}
.au-avatar {
    width: 92px;
    height: 92px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--primary-100);
    flex-shrink: 0;
}
.au-breadcrumb { font-size: 13px; color: var(--gray-500); margin-bottom: 8px; }
.au-breadcrumb a { color: var(--primary); font-weight: 600; text-decoration: none; }
.au-name { font-size: 1.65rem; font-weight: 800; color: var(--gray-900); margin: 0 0 4px; }
.au-role { font-size: 0.92rem; color: var(--primary); font-weight: 700; margin-bottom: 10px; }
.au-bio { font-size: 0.9rem; color: var(--gray-600); line-height: 1.68; margin-bottom: 14px; }
.au-links { display: flex; gap: 10px; flex-wrap: wrap; }
.au-link-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 999px;
    background: var(--primary-50);
    border: 1px solid var(--primary-100);
    color: var(--primary-dark) !important;
    font-size: 0.8rem;
    font-weight: 700;
    text-decoration: none !important;
}
.au-wrap { max-width: 1120px; margin: 0 auto; padding: 36px 20px 64px; }
.au-sec-title { font-size: 1.3rem; font-weight: 800; color: #0f172a; margin-bottom: 18px; }
.au-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 20px;
}
.au-post-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
}
.au-post-cat {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    color: #2563eb;
    background: #eff6ff;
    padding: 3px 10px;
    border-radius: 999px;
    margin-bottom: 10px;
}
.au-post-title { font-size: 1.02rem; font-weight: 700; color: #0f172a; line-height: 1.45; margin-bottom: 8px; }
.au-post-title a { color: inherit; text-decoration: none; }
.au-post-title a:hover { color: #2563eb; }
.au-post-excerpt { font-size: 0.85rem; color: #64748b; line-height: 1.6; margin-bottom: 12px; }
.au-post-meta { font-size: 12px; color: #94a3b8; }
@media (max-width: 640px) {
    .au-hero-inner { flex-direction: column; text-align: center; }
    .au-links { justify-content: center; }
}
</style>
@endsection

@section('content')
<section class="au-hero">
    <div class="au-hero-inner">
        <img src="{{ asset(ltrim($author['avatar'], '/')) }}" alt="{{ $author['name'] }}" class="au-avatar" width="96" height="96">
        <div>
            <div class="au-breadcrumb">
                <a href="{{ url('/') }}">Trang chủ</a> › <a href="{{ route('pages.about') }}">Giới thiệu</a> › <span>{{ $author['name'] }}</span>
            </div>
            <h1 class="au-name">{{ $author['name'] }}</h1>
            <div class="au-role">{{ $author['job_title'] }} @if(!empty($author['experience'])) • {{ $author['experience'] }} @endif</div>
            <p class="au-bio">{{ $author['bio'] }}</p>
            <div class="au-links">
                @if(!empty($author['facebook']))
                    <a href="{{ $author['facebook'] }}" target="_blank" rel="noopener nofollow" class="au-link-pill">📘 Facebook xác thực</a>
                @endif
                @if(!empty($author['zalo']))
                    <a href="https://zalo.me/{{ $author['zalo'] }}" target="_blank" rel="noopener" class="au-link-pill">💬 Zalo {{ $author['zalo'] }}</a>
                @endif
                <a href="{{ route('pages.about') }}" class="au-link-pill">🛡️ Đội ngũ UnlockTool.us</a>
            </div>
        </div>
    </div>
</section>

<div class="au-wrap">
    <h2 class="au-sec-title">Bài viết hướng dẫn kỹ thuật bởi {{ $author['name'] }}</h2>
    @if($posts && $posts->count() > 0)
        <div class="au-grid">
            @foreach($posts as $p)
            <article class="au-post-card">
                <span class="au-post-cat">{{ $p->category }}</span>
                <h3 class="au-post-title">
                    <a href="{{ route('blog.show', $p->slug) }}">{{ str_ireplace('Thuetaikhoan.net', 'UnlockTool.us', $p->title) }}</a>
                </h3>
                <p class="au-post-excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($p->excerpt ?: $p->content), 120) }}</p>
                <div class="au-post-meta">
                    📅 {{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y') }} • 👁 {{ number_format($p->views) }} lượt xem
                </div>
            </article>
            @endforeach
        </div>
        @if($posts->hasPages())
            <div style="margin-top: 24px; display: flex; justify-content: center;">
                {{ $posts->links() }}
            </div>
        @endif
    @else
        <p style="color: #64748b;">Xem toàn bộ kho tài liệu kỹ thuật tại <a href="{{ route('blog.index') }}">Blog UnlockTool.us</a>.</p>
    @endif
</div>
@endsection
