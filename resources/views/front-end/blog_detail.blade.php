@extends('front-end.layout.main')

@section('styles')
<style>
    html,
    body,
    .main-page {
        background-color: #FAF7F0 !important;
    }

    .v3-header {
        border-bottom: none !important;
    }

    .v3-blog-detail-sec {
        background: #FAF7F0;
        padding: 28px 0 68px;
        font-family: 'Figtree', 'DM Sans', sans-serif;
        color: #303632;
    }

    .v3-blog-detail-container {
        width: 100%;
        max-width: 1080px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Breadcrumbs */
    .v3-blog-breadcrumbs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 13px;
        color: #5E6862;
        margin-bottom: 22px;
    }

    .v3-blog-breadcrumbs a {
        color: #426354;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .v3-blog-breadcrumbs a:hover {
        color: #9C5363;
        text-decoration: underline;
    }

    .v3-blog-bc-sep {
        color: #9CA39F;
    }

    .v3-blog-bc-current {
        color: #303632;
        font-weight: 500;
    }

    /* Main Article Card */
    .v3-blog-article-card {
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 16px;
        padding: 38px 44px;
        box-shadow: 0 12px 32px rgba(20, 26, 22, 0.05);
    }

    .v3-blog-cat-pill {
        display: inline-block;
        background: #E9F2EC;
        color: #1F4A37 !important;
        border: 1px solid #C8D2CB;
        border-radius: 999px;
        padding: 4px 13px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        text-decoration: none !important;
        margin-bottom: 14px;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .v3-blog-cat-pill:hover {
        background: #F5E7E9;
        border-color: #E1B1BA;
    }

    .v3-blog-title {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 32px;
        font-weight: 400;
        color: #1F4A37 !important;
        line-height: 1.24;
        margin: 0 0 14px 0;
    }

    .v3-blog-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        font-size: 14px;
        color: #5E6862;
        padding-bottom: 22px;
        margin-bottom: 26px;
        border-bottom: 1px solid #ECE7DC;
    }

    .v3-blog-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .v3-blog-meta i {
        color: #506B5B;
        font-size: 13px;
    }

    .v3-blog-hero-img {
        width: 100%;
        border-radius: 12px;
        border: 1px solid #E4DEC9;
        overflow: hidden;
        margin-bottom: 28px;
        background: #FAF7F0;
    }

    .v3-blog-hero-img img {
        width: 100%;
        max-height: 500px;
        object-fit: cover;
        display: block;
    }

    /* Article Body */
    .blog-post-body {
        font-size: 15px;
        line-height: 1.7;
        color: #303632 !important;
    }

    .blog-post-body p,
    .blog-post-body li {
        font-size: 15px !important;
        color: #303632 !important;
        font-family: 'Figtree', 'DM Sans', sans-serif !important;
        line-height: 1.7 !important;
    }

    .blog-post-body span,
    .blog-post-body div {
        color: #303632 !important;
        font-family: 'Figtree', 'DM Sans', sans-serif !important;
        line-height: 1.7 !important;
    }

    .blog-post-body h1,
    .blog-post-body h2,
    .blog-post-body h3,
    .blog-post-body h4,
    .blog-post-body h5,
    .blog-post-body h6 {
        font-family: 'Figtree', 'DM Sans', sans-serif !important;
        font-weight: 700 !important;
        color: #1F4A37 !important;
        margin: 24px 0 10px !important;
        line-height: 1.3 !important;
        letter-spacing: -0.01em;
    }

    .blog-post-body h1 { font-size: 26px !important; }
    .blog-post-body h2 { font-size: 22px !important; }
    .blog-post-body h3 { font-size: 19px !important; }
    .blog-post-body h4 { font-size: 17px !important; }
    .blog-post-body h5 { font-size: 15.5px !important; }
    .blog-post-body h6 { font-size: 14.5px !important; }

    .blog-post-body strong,
    .blog-post-body b {
        font-weight: 700 !important;
        color: #1F4A37 !important;
    }

    .blog-post-body a {
        color: #426354 !important;
        text-decoration: underline !important;
        font-weight: 600;
    }

    .blog-post-body a:hover {
        color: #9C5363 !important;
    }

    .blog-post-body ul,
    .blog-post-body ol {
        padding-left: 24px;
        margin: 10px 0 18px;
    }

    .blog-post-body ul {
        list-style: disc !important;
    }

    .blog-post-body ol {
        list-style: decimal !important;
    }

    .blog-post-body li {
        display: list-item !important;
        list-style: inherit !important;
        margin-bottom: 6px;
    }

    .blog-post-body li::marker {
        color: #426354;
    }

    .blog-post-body img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        margin: 14px 0;
    }

    /* Prev / Next Navigation */
    .v3-blog-post-nav {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-top: 26px;
    }

    .v3-blog-nav-card {
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 14px;
        padding: 20px 24px;
        text-decoration: none !important;
        box-shadow: 0 8px 22px rgba(20, 26, 22, 0.04);
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .v3-blog-nav-card:hover {
        transform: translateY(-3px);
        border-color: #426354;
        box-shadow: 0 12px 26px rgba(66, 99, 84, 0.11);
    }

    .v3-blog-nav-card--next {
        text-align: right;
        align-items: flex-end;
    }

    .v3-blog-nav-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #506B5B;
        margin-bottom: 6px;
    }

    .v3-blog-nav-title {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 18px;
        color: #1F4A37;
        line-height: 1.35;
    }

    /* Mobile & Tablet */
    @media (max-width: 767px) {
        .v3-blog-detail-sec {
            padding: 20px 0 48px;
        }
        .v3-blog-detail-container {
            padding: 0 16px;
        }
        .v3-blog-article-card {
            padding: 24px 18px;
            border-radius: 12px;
        }
        .v3-blog-title {
            font-size: 27px;
        }
        .v3-blog-post-nav {
            grid-template-columns: 1fr;
        }
        .v3-blog-nav-card--next {
            text-align: left;
            align-items: flex-start;
        }
    }
</style>
@endsection

@section('content')
@php
    $author = $blog_details->user;
    $authorName = $author?->first_name
        ? trim($author->first_name . ' ' . ($author->last_name ?? ''))
        : ($author->username ?? 'Terri Pangas');
    $blogBody = html_entity_decode($blog_details->description);
    $blogBody = preg_replace('/<(\/?)h1\b/i', '<$1h2', $blogBody);
@endphp

<section class="v3-blog-detail-sec">
    <div class="v3-blog-detail-container">
        <!-- Breadcrumbs -->
        <nav class="v3-blog-breadcrumbs" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span class="v3-blog-bc-sep" aria-hidden="true">»</span>
            <a href="{{ route('blogs') }}">Blog</a>
            <span class="v3-blog-bc-sep" aria-hidden="true">»</span>
            <span class="v3-blog-bc-current">{{ $blog_details->title }}</span>
        </nav>

        <!-- Article Card -->
        <article class="v3-blog-article-card">
            <a href="{{ route('blogs') }}" class="v3-blog-cat-pill">
                {{ optional($blog_details->category)->name ?? 'Uncategorized' }}
            </a>

            <h1 class="v3-blog-title">{{ $blog_details->title }}</h1>

            <div class="v3-blog-meta">
                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ $blog_details->updated_at->format('F d, Y') }}</span>
                <span><i class="fa-regular fa-user" aria-hidden="true"></i> By {{ $authorName }}</span>
            </div>

            @php
                $normalizedBlogImage = !empty($blog_details->image)
                    ? ltrim(str_replace('\\', '/', $blog_details->image), '/')
                    : null;
            @endphp
            @if ($normalizedBlogImage && file_exists(public_path($normalizedBlogImage)))
                <div class="v3-blog-hero-img">
                    <img src="{{ app(App\Services\PageDataService::class)->getBlogImageUrl($blog_details->image) }}" alt="{{ $blog_details->title }}">
                </div>
            @endif

            <div class="blog-post-body">
                {!! $blogBody !!}
            </div>
        </article>

        <!-- Previous / Next Post -->
        @if ($previousBlog != null || $nextBlog != null)
            <nav class="v3-blog-post-nav" aria-label="Post navigation">
                @if ($previousBlog != null)
                    <a href="{{ route('blog-detail', ['slug' => $previousBlog->slug]) }}" class="v3-blog-nav-card">
                        <span class="v3-blog-nav-label"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Previous Post</span>
                        <span class="v3-blog-nav-title">{{ $previousBlog->title }}</span>
                    </a>
                @else
                    <div></div>
                @endif

                @if ($nextBlog != null)
                    <a href="{{ route('blog-detail', ['slug' => $nextBlog->slug]) }}" class="v3-blog-nav-card v3-blog-nav-card--next">
                        <span class="v3-blog-nav-label">Next Post <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                        <span class="v3-blog-nav-title">{{ $nextBlog->title }}</span>
                    </a>
                @endif
            </nav>
        @endif
    </div>
</section>
@endsection

@section('scripts')
    <script>
        if (typeof $ !== 'undefined' && $.fn.slick && $('.fade-slider').length) {
            $('.fade-slider').slick({
                autoplay: true,
                dots: true,
                infinite: true,
                speed: 500,
                fade: true,
                cssEase: 'linear'
            });
        }

        if (typeof $ !== 'undefined') {
            $(document).ready(function () {
                $('.restoration-cls').attr('href', "{{ url('home') }}");
            });
        }
    </script>
@endsection
