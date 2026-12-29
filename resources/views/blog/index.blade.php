@extends('layouts.app')

@php
    $blogPage = max(1, (int) request('page', 1));
    $blogCategory = request()->route('category');
    $blogSearch = trim((string) request('search', ''));
    $blogBaseCanonical = \App\Support\CanonicalUrl::to('/blog');
    $homeCanonical = rtrim(\App\Support\CanonicalUrl::to('/'), '/');

    if ($blogSearch !== '') {
        $blogTitle = 'Kết quả tìm kiếm bài viết | UnlockTool.us';
        $blogDescription = 'Kết quả tìm kiếm trong thư viện hướng dẫn UnlockTool và sửa chữa điện thoại.';
        $blogCanonical = $blogBaseCanonical;
        $blogRobots = 'noindex, follow';
    } elseif ($blogCategory) {
        $blogTitle = "Bài Viết {$blogCategory} – Hướng Dẫn UnlockTool | UnlockTool.us";
        $blogDescription = "Tổng hợp hướng dẫn và kinh nghiệm thực chiến về {$blogCategory} dành cho kỹ thuật viên sửa chữa điện thoại.";
        $blogCanonical = \App\Support\CanonicalUrl::to('/blog/category/' . rawurlencode($blogCategory));
        $blogRobots = 'index, follow, max-image-preview:large';
    } else {
        $blogTitle = 'Blog UnlockTool – Hướng Dẫn FRP, Flash Firmware & Mở Khóa';
        $blogDescription = 'Thư viện hướng dẫn sử dụng UnlockTool, xóa FRP Samsung, Xiaomi, bypass iCloud, cài USB Driver và xử lý lỗi thực chiến cho thợ GSM.';
        $blogCanonical = $blogBaseCanonical;
        $blogRobots = 'index, follow, max-image-preview:large';
    }

    if ($blogPage > 1 && $blogSearch === '') {
        $blogTitle .= " – Trang {$blogPage}";
        $blogCanonical .= '?page=' . $blogPage;
        $blogRobots = 'noindex, follow';
    }

    $breadcrumbItems = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => $homeCanonical],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => $blogBaseCanonical],
    ];
    if ($blogCategory) {
        $breadcrumbItems[] = [
            '@type' => 'ListItem',
            'position' => 3,
            'name' => $blogCategory,
            'item' => \App\Support\CanonicalUrl::to('/blog/category/' . rawurlencode($blogCategory)),
        ];
    }

    $collectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        '@id' => $blogCanonical . '#collection',
        'url' => $blogCanonical,
        'name' => $blogTitle,
        'description' => $blogDescription,
        'inLanguage' => 'vi',
        'isPartOf' => ['@id' => $homeCanonical . '/#website'],
    ];
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbItems,
    ];
    $jsonLdFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
@endphp

@section('title', $blogTitle)
@section('meta_description', $blogDescription)
@section('canonical_url', $blogCanonical)
@section('robots_meta', $blogRobots)

@section('schema')
@if($blogSearch === '')
<script type="application/ld+json">{!! json_encode($collectionSchema, $jsonLdFlags) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, $jsonLdFlags) !!}</script>
@endif
@endsection

@section('head')
@if($posts->previousPageUrl())
<link rel="prev" href="{{ $posts->previousPageUrl() }}">
@endif
@if($posts->nextPageUrl())
<link rel="next" href="{{ $posts->nextPageUrl() }}">
@endif
<style>
.bl-header-band {
    background:
        radial-gradient(circle at 10% 18%, rgba(37, 99, 235, 0.13) 0%, transparent 44%),
        radial-gradient(circle at 88% 20%, rgba(249, 115, 22, 0.11) 0%, transparent 42%),
        radial-gradient(circle at 75% 85%, rgba(124, 58, 237, 0.08) 0%, transparent 45%),
        linear-gradient(180deg, #EAF2FF 0%, #FFFFFF 65%, #F8FAFC 100%);
    border-bottom: 1px solid rgba(203, 213, 225, 0.85);
    padding: 34px 0 28px;
}
.bl-head-row {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
}
.bl-badge {
    display: inline-block;
    padding: 4px 11px;
    border-radius: var(--radius-full);
    background: var(--primary-50);
    color: var(--primary);
    font-size: 11.5px;
    font-weight: 800;
    margin-bottom: 8px;
}
.bl-title {
    font-size: clamp(1.45rem, 2.5vw, 1.95rem);
    font-weight: 800;
    color: var(--gray-900);
    margin: 0 0 6px;
}
.bl-desc {
    font-size: 13.5px;
    color: var(--gray-500);
    margin: 0;
}
.bl-search-form {
    display: flex;
    align-items: center;
    background: var(--gray-50);
    border: 1px solid var(--gray-300);
    border-radius: 11px;
    padding: 3px 3px 3px 12px;
    width: 320px;
    max-width: 100%;
}
.bl-search-form:focus-within {
    background: var(--white);
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}
.bl-search-input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 13px;
    color: var(--gray-900);
    outline: none;
    min-width: 0;
}
.bl-search-btn {
    height: 32px;
    padding: 0 14px;
    border: none;
    border-radius: 8px;
    background: var(--primary);
    color: var(--white);
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
}
.bl-main {
    padding: 24px 0 60px;
}
.bl-categories {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}
.bl-cat-pill {
    padding: 6px 14px;
    background: var(--surface);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius-full);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--gray-700) !important;
    text-decoration: none !important;
    transition: all 0.15s ease;
}
.bl-cat-pill:hover {
    border-color: var(--primary-200);
    color: var(--primary) !important;
}
.bl-cat-pill.active {
    background: var(--primary);
    border-color: var(--primary);
    color: var(--white) !important;
}
.bl-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}
.bl-card {
    background: var(--surface);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-xs);
    display: flex;
    flex-direction: column;
    transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
}
.bl-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-200);
}
.bl-card-thumb {
    height: 175px;
    background: linear-gradient(135deg, var(--primary-50) 0%, var(--primary-100) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-bottom: 1px solid var(--gray-100);
    color: var(--primary);
    font-weight: 800;
    font-size: 13px;
    letter-spacing: 0.04em;
}
.bl-card-body {
    padding: 18px 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.bl-card-cat {
    align-self: flex-start;
    background: var(--primary-50);
    color: var(--primary);
    padding: 3px 10px;
    border-radius: var(--radius-full);
    font-size: 11.5px;
    font-weight: 700;
    margin-bottom: 10px;
}
.bl-card-title {
    font-size: 1rem;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 8px;
    line-height: 1.42;
}
.bl-card-title a {
    color: inherit;
    text-decoration: none;
}
.bl-card-title a:hover {
    color: var(--primary);
}
.bl-card-excerpt {
    font-size: 13px;
    color: var(--gray-500);
    line-height: 1.6;
    margin-bottom: 14px;
    flex: 1;
}
.bl-card-meta {
    padding-top: 12px;
    border-top: 1px solid var(--gray-100);
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: var(--gray-400);
    font-family: var(--font-mono);
}
.bl-pagination {
    margin-top: 28px;
    display: flex;
    justify-content: center;
}
@media (max-width: 960px) {
    .bl-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 620px) {
    .bl-grid { grid-template-columns: 1fr; }
    .bl-search-form { width: 100%; }
}
</style>
@endsection

@section('content')
<section class="bl-header-band">
    <div class="ut-container bl-head-row">
        <div>
            <span class="bl-badge">Thư Viện Kỹ Thuật GSM</span>
            <h1 class="bl-title">{{ $blogCategory ? "Chuyên mục: {$blogCategory}" : 'Hướng Dẫn UnlockTool & Phần Mềm GSM' }}</h1>
            <p class="bl-desc">Tài liệu cài Driver, xóa FRP Samsung, MiCloud Xiaomi &amp; xử lý lỗi thực chiến dành cho thợ kỹ thuật</p>
        </div>

        <form class="bl-search-form" action="{{ route('blog.index') }}" method="GET">
            <label for="blog-search-input" class="sr-only">Tìm bài viết</label>
            <input id="blog-search-input" type="search" name="search" class="bl-search-input" placeholder="Tìm bài hướng dẫn..." value="{{ request('search') }}">
            <button type="submit" class="bl-search-btn">Tìm</button>
        </form>
    </div>
</section>

<section class="bl-main">
    <div class="ut-container">
        @if($categories->isNotEmpty())
            <div class="bl-categories">
                <a href="{{ route('blog.index') }}" class="bl-cat-pill {{ !$blogCategory ? 'active' : '' }}">Tất cả bài viết</a>
                @foreach($categories as $cat)
                    <a href="{{ route('blog.category', $cat->category) }}" class="bl-cat-pill {{ $blogCategory === $cat->category ? 'active' : '' }}">
                        {{ $cat->category }} ({{ $cat->count }})
                    </a>
                @endforeach
            </div>
        @endif

        <div class="bl-grid">
            @forelse($posts as $post)
                <article class="bl-card">
                    <a href="{{ route('blog.show', $post->slug) }}" class="bl-card-thumb">
                        @if($post->image)
                            <img src="{{ $post->image }}" alt="{{ $post->title }}" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <span>UNLOCKTOOL GUIDE</span>
                        @endif
                    </a>
                    <div class="bl-card-body">
                        <span class="bl-card-cat">{{ $post->category }}</span>
                        <h2 class="bl-card-title">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ str_ireplace('Thuetaikhoan.net', 'UnlockTool.us', $post->title) }}</a>
                        </h2>
                        <p class="bl-card-excerpt">{{ Str::limit(strip_tags($post->excerpt ?: $post->content), 120) }}</p>
                        <div class="bl-card-meta">
                            <span>{{ \Carbon\Carbon::parse($post->created_at)->format('d/m/Y') }}</span>
                            <span>{{ number_format($post->views) }} lượt xem</span>
                        </div>
                    </div>
                </article>
            @empty
                <div style="grid-column: 1/-1; text-align: center; padding: 52px 20px; background: var(--surface); border: 1px solid var(--gray-200); border-radius: 16px;">
                    <h3 style="font-size: 1.05rem; font-weight: 800; margin-bottom: 6px;">Không tìm thấy bài viết phù hợp</h3>
                    <p style="font-size: 13.5px; color: var(--gray-500);">Vui lòng thử từ khóa khác hoặc xem toàn bộ danh mục.</p>
                </div>
            @endforelse
        </div>

        @if($posts->hasPages())
            <div class="bl-pagination">{{ $posts->links() }}</div>
        @endif
    </div>
</section>
@endsection
