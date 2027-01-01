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

    /* Hero Banner */
    .v3-blogs-hero {
        background: linear-gradient(135deg, #527364 0%, #426354 55%, #354D40 100%);
        border-bottom: 3px solid #E1B1BA;
        padding: 46px 24px 48px;
        text-align: center;
        color: #FFFFFF;
    }

    .v3-blogs-hero-inner {
        max-width: 780px;
        margin: 0 auto;
    }

    .v3-blogs-eyebrow {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: #FAF7F0;
        margin-bottom: 14px;
    }

    .v3-blogs-hero h1 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: clamp(28px, 3.6vw, 42px);
        font-weight: 400;
        color: #FFFFFF !important;
        margin: 0;
        line-height: 1.2;
    }

    /* Blog Grid Section */
    .v3-blogs-section {
        background: #FAF7F0;
        padding: 48px 0 72px;
        font-family: 'Figtree', 'DM Sans', sans-serif;
    }

    .v3-blogs-container {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .v3-blogs-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 26px;
    }

    .v3-blog-card {
        display: flex;
        flex-direction: column;
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 26px rgba(20, 26, 22, 0.04);
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .v3-blog-card:hover {
        transform: translateY(-4px);
        border-color: #426354;
        box-shadow: 0 16px 34px rgba(66, 99, 84, 0.12);
    }

    .v3-blog-thumb {
        display: block;
        width: 100%;
        aspect-ratio: 16 / 10;
        background: #FAF7F0;
        border-bottom: 1px solid #ECE7DC;
        overflow: hidden;
    }

    .v3-blog-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }

    .v3-blog-card:hover .v3-blog-thumb img {
        transform: scale(1.03);
    }

    .v3-blog-thumb--logo {
        background: #FFFFFF;
        padding: 20px 28px;
    }

    .v3-blog-thumb--logo img {
        object-fit: contain;
    }

    .v3-blog-card-body {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        padding: 22px 24px 24px;
    }

    .v3-blog-card-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 12.5px;
        color: #5E6862;
        margin-bottom: 10px;
    }

    .v3-blog-meta-dot {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #B9C2BC;
        display: inline-block;
    }

    .v3-blog-card-title {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 21px;
        font-weight: 400;
        line-height: 1.3;
        margin: 0 0 10px;
    }

    .v3-blog-card-title a {
        color: #1F4A37 !important;
        text-decoration: none !important;
        transition: color 0.2s ease;
    }

    .v3-blog-card:hover .v3-blog-card-title a {
        color: #426354 !important;
    }

    .v3-blog-card-excerpt {
        font-size: 14.5px;
        line-height: 1.65;
        color: #4A524D;
        margin: 0 0 18px;
        flex: 1 1 auto;
    }

    .v3-blog-read-more {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 14px;
        font-weight: 600;
        color: #426354 !important;
        text-decoration: none !important;
        transition: color 0.2s ease, gap 0.2s ease;
    }

    .v3-blog-read-more:hover {
        color: #9C5363 !important;
        gap: 10px;
    }

    .v3-blogs-empty {
        grid-column: 1 / -1;
        text-align: center;
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 14px;
        padding: 40px 24px;
        color: #5E6862;
        font-size: 15px;
    }

    @media (max-width: 991px) {
        .v3-blogs-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }
    }

    @media (max-width: 640px) {
        .v3-blogs-hero {
            padding: 34px 18px 36px;
        }
        .v3-blogs-section {
            padding: 32px 0 52px;
        }
        .v3-blogs-container {
            padding: 0 16px;
        }
        .v3-blogs-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }
        .v3-blog-card-body {
            padding: 18px 18px 20px;
        }
    }
</style>
@endsection

@section('content')
@php
    $PageDataService = app(App\Services\PageDataService::class);
    $blogs = $PageDataService->getWebBlogs();
@endphp

<section class="v3-blogs-hero">
    <div class="v3-blogs-hero-inner">
        <span class="v3-blogs-eyebrow">Photography Blog</span>
        <h1>{{ $page_content['photo_printing_blog_title'] ?? 'Shadows Affordable Memories Blog' }}</h1>
    </div>
</section>

<section class="v3-blogs-section">
    <div class="v3-blogs-container">
        <div class="v3-blogs-grid">
            @forelse (($blogs ?? []) as $value)
                @php
                    $authorName = ($value->user->first_name ?? null)
                        ? trim($value->user->first_name . ' ' . ($value->user->last_name ?? ''))
                        : ($value->user->username ?? 'Terri Pangas');
                    $normalizedImg = !empty($value->image)
                        ? ltrim(str_replace('\\', '/', $value->image), '/')
                        : null;
                    $hasRealImage = $normalizedImg && file_exists(public_path($normalizedImg));
                    $imgUrl = $PageDataService->getBlogImageUrl($value->image);
                @endphp
                <article class="v3-blog-card">
                    <a href="{{ route('blog-detail', ['slug' => $value->slug]) }}" class="v3-blog-thumb {{ $hasRealImage ? '' : 'v3-blog-thumb--logo' }}">
                        <img src="{{ $imgUrl }}" alt="{{ $value->title }}">
                    </a>
                    <div class="v3-blog-card-body">
                        <div class="v3-blog-card-meta">
                            <span>By {{ $authorName }}</span>
                            <span class="v3-blog-meta-dot" aria-hidden="true"></span>
                            <span>{{ $value->updated_at->format('F d, Y') }}</span>
                        </div>
                        <h2 class="v3-blog-card-title">
                            <a href="{{ route('blog-detail', ['slug' => $value->slug]) }}">{{ $value->title }}</a>
                        </h2>
                        <p class="v3-blog-card-excerpt">
                            {{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($value->description)), 180) }}
                        </p>
                        <a href="{{ route('blog-detail', ['slug' => $value->slug]) }}" class="v3-blog-read-more">
                            Read More <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div class="v3-blogs-empty">No blog posts yet.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@section('scripts')
    <script>
        if (typeof AOS !== 'undefined') {
            AOS.init({ duration: 1200 });
        }
    </script>
@endsection
