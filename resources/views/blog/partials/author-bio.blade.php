@php
    $bioAuthorName = $authorProfile['name'] ?? 'Trần Kế Khang';
    $bioJobTitle = $authorProfile['job_title'] ?? 'Founder & Kỹ thuật viên GSM';
    $bioFacebook = $authorProfile['facebook'] ?? null;
    $bioSlug = $authorProfile['slug'] ?? null;
    $bioProfileUrl = $bioSlug ? \App\Support\CanonicalUrl::to('/tac-gia/' . $bioSlug) : null;
    $bioAboutUrl = \App\Support\CanonicalUrl::to('/gioi-thieu');
    $bioAvatar = asset(ltrim($authorProfile['avatar'] ?? 'images/logo-opt.webp', '/'));
    $bioShort = $authorProfile['short_bio'] ?? ($bioJobTitle . ' tại UnlockTool.us.');
@endphp
<div class="blog-author-bio" id="blog-author-bio">
    <img src="{{ $bioAvatar }}" alt="{{ $bioAuthorName }} - {{ $bioJobTitle }}" width="56" height="56" loading="lazy" decoding="async">
    <div class="blog-author-bio-body">
        <p class="blog-author-bio-heading">
            Tác giả &amp; Kiểm duyệt kỹ thuật:
            @if($bioProfileUrl)
                <a href="{{ $bioProfileUrl }}">{{ $bioAuthorName }}</a>
            @else
                <strong>{{ $bioAuthorName }}</strong>
            @endif
            <span class="blog-author-bio-role">{{ $bioJobTitle }}</span>
        </p>
        <p class="blog-author-bio-desc">
            {{ $bioShort }}
            @if($bioFacebook)
                <a href="{{ $bioFacebook }}" target="_blank" rel="noopener nofollow">Facebook</a> ·
            @endif
            @if($bioProfileUrl)
                <a href="{{ $bioProfileUrl }}">Hồ sơ &amp; bài viết</a> ·
            @endif
            <a href="{{ $bioAboutUrl }}">Giới thiệu đội ngũ</a>
        </p>
    </div>
</div>
