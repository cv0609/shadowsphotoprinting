@extends('front-end.layout.main')
@section('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Lato:ital,wght@0,400;0,700;1,400&family=Playfair+Display:ital,wght@0,500;0,700;1,500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/shadows-monthly.css') }}?v=60">
<style>
    header.v3-header,
    .v3-header {
        border-bottom: 0 !important;
        box-shadow: none !important;
    }
</style>
@endsection
@section('content')
@php
    $PageDataService = app(App\Services\PageDataService::class);
    $categories = $PageDataService->getBlogCategories();
    $latestEdition = $PageDataService->getLatestMonthlyEdition();
    $previousEditions = $PageDataService->getPreviousMonthlyEditions($latestEdition);
    $heroImage = $PageDataService->getShadowsMonthlyHeroImage();
    $libraryBlogs = $PageDataService->getLibraryBlogsExcludingEdition($latestEdition);
    $activeCategory = request('category');
    $editionWelcome = $latestEdition
        ? ($latestEdition->welcome_note ?: ($latestEdition->intro ?: $latestEdition->editor_note))
        : null;
    $categoryIcons = [
        'photography-tips' => 'fa-solid fa-camera',
        'printing-advice' => 'fa-solid fa-print',
        'product-guides' => 'fa-solid fa-box-open',
        'family-stories' => 'fa-solid fa-heart',
        'community-stories' => 'fa-solid fa-users',
        'behind-the-scenes' => 'fa-solid fa-clapperboard',
        'helpful-information' => 'fa-regular fa-lightbulb',
        'inspiration' => 'fa-solid fa-leaf',
        'general-inspiration' => 'fa-solid fa-leaf',
    ];
@endphp

<div class="sm-page sm-page--magazine">
    <section class="sm-hero-split" aria-label="Shadows Monthly">
        <img
            class="sm-hero-split__bg"
            src="{{ asset('assets/images/shadows-monthly/hero-banner-clean.jpg') }}?v=4"
            alt="Shadows Monthly — From Our Family to Yours"
        >
        <div class="sm-hero-split__text">
            <div class="sm-hero-split__content">
                <h1 class="sm-hero-split__title">
                    <span class="sm-hero-split__brand">SHADOWS</span>
                    <span class="sm-hero-split__monthly">Monthly <i class="fa-regular fa-heart" aria-hidden="true"></i></span>
                </h1>
                <div class="sm-hero-split__family">
                    <span>From Our Family to Yours</span>
                </div>
                <p class="sm-hero-split__tagline">Celebrating the Memories Australians Are Making</p>
                <svg class="sm-hero-split__swash" viewBox="0 0 260 12" fill="none" aria-hidden="true">
                    <path d="M4 9C75 2 185 2 256 8" stroke="#D99BA8" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <div class="sm-hero-split__welcome-pill">Welcome!</div>
                <p class="sm-hero-split__desc">
                    Pull up a chair, make yourself a cuppa, and spend a few quiet moments with us. Each month we share stories from our family, inspiring places around Australia, community events, photography ideas and the memories that make life so special.
                </p>
                @if ($latestEdition)
                    <a class="sm-hero-split__cta" href="#latest-edition">
                        Explore {{ $latestEdition->edition_label }} Edition <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
                    </a>
                @else
                    <a class="sm-hero-split__cta" href="#library">
                        Explore Our Stories <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
        <div class="sm-hero-split__media">
            <img
                src="{{ asset('assets/images/shadows-monthly/hero-banner-clean.jpg') }}?v=4"
                alt="Shadows Monthly — From Our Family to Yours"
            >
        </div>
    </section>

    <section class="sm-section sm-section--cream" id="latest-edition">
        <div class="sm-container">
            <div class="sm-section__head">
                <h2>Latest Shadows Monthly Edition</h2>
                <p>Our newest magazine-style issue — cover, welcome note, and featured stories.</p>
            </div>

            @if ($latestEdition)
                <article class="sm-edition-card">
                    <figure class="sm-edition-card__media">
                        <img
                            src="{{ $PageDataService->getMonthlyEditionCoverUrl($latestEdition->cover_image, $heroImage) }}"
                            alt="{{ $latestEdition->title }}"
                            onerror="this.onerror=null;this.src='{{ $heroImage }}';"
                        >
                    </figure>
                    <div class="sm-edition-card__content">
                        <div class="sm-edition-card__badges">
                            <span class="sm-edition-card__meta">Latest Edition</span>
                            <span class="sm-edition-card__date">{{ $latestEdition->edition_label }}</span>
                        </div>
                        <h3>{{ $latestEdition->title }}</h3>
                        @if ($editionWelcome)
                            <div class="sm-edition-card__intro">
                                {{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($editionWelcome)), 320) }}
                            </div>
                        @endif
                        <a class="sm-btn sm-btn--lg" href="{{ route('shadows-monthly.edition', $latestEdition->slug) }}">
                            Read Latest Edition <i class="fa-solid fa-arrow-right-long"></i>
                        </a>
                    </div>
                </article>

                @if ($latestEdition->blogs->count())
                    <div class="sm-edition-featured sm-section--featured-inner">
                        <div class="sm-section__head sm-section__head--tight">
                            <h3>This Month’s Stories</h3>
                            <p>Stories curated inside this edition.</p>
                        </div>

                        <div class="sm-carousel-wrap">
                            <div class="sm-featured-carousel">
                                @foreach ($latestEdition->blogs as $value)
                                    @php
                                        $authorName = ($value->user->first_name ?? null)
                                            ? trim($value->user->first_name . ' ' . ($value->user->last_name ?? ''))
                                            : ($value->user->username ?? 'Terri Pangas');
                                    @endphp
                                    <div class="sm-featured-slide">
                                        <article class="sm-card sm-card--magazine">
                                            <a href="{{ route('blog-detail', ['slug' => $value->slug]) }}" class="sm-card__media">
                                                <img src="{{ $PageDataService->getBlogImageUrl($value->image) }}" alt="{{ $value->title }}">
                                            </a>
                                            <div class="sm-card__body">
                                                <span class="sm-badge">Editor’s Pick</span>
                                                <h3>
                                                    <a href="{{ route('blog-detail', ['slug' => $value->slug]) }}">{{ $value->title }}</a>
                                                </h3>
                                                <div class="sm-card__meta">By {{ $authorName }} · {{ $value->updated_at->format('F d, Y') }}</div>
                                                <p class="sm-card__excerpt">
                                                    {{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($value->description)), 120) }}
                                                </p>
                                                <a class="sm-card__link" href="{{ route('blog-detail', ['slug' => $value->slug]) }}">
                                                    Read Story <i class="fa-solid fa-arrow-right-long"></i>
                                                </a>
                                            </div>
                                        </article>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <div class="sm-empty">
                    The first Shadows Monthly edition is on its way. Meanwhile, explore our story library below.
                </div>
            @endif
        </div>
    </section>

    @if ($previousEditions->count())
        <div class="sm-divider" aria-hidden="true"><span>❦</span></div>

        <section class="sm-section sm-section--white" id="previous-editions">
            <div class="sm-container">
                <div class="sm-section__head">
                    <h2>Previous Editions</h2>
                    <p>Browse earlier Shadows Monthly issues — nothing lost, everything kept.</p>
                </div>

                <div class="sm-previous-row">
                    @foreach ($previousEditions as $pastEdition)
                        <article class="sm-previous-card sm-previous-card--cover">
                            <a href="{{ route('shadows-monthly.edition', $pastEdition->slug) }}" class="sm-previous-card__media">
                                <img
                                    src="{{ $PageDataService->getMonthlyEditionCoverUrl($pastEdition->cover_image, $heroImage) }}"
                                    alt="{{ $pastEdition->title }}"
                                    onerror="this.onerror=null;this.src='{{ $heroImage }}';"
                                >
                            </a>
                            <div class="sm-previous-card__body">
                                <span class="sm-previous-card__meta">{{ $pastEdition->edition_label }}</span>
                                <h3>
                                    <a href="{{ route('shadows-monthly.edition', $pastEdition->slug) }}">{{ $pastEdition->title }}</a>
                                </h3>
                                @if ($pastEdition->welcome_note || $pastEdition->intro)
                                    <p class="sm-previous-card__excerpt">
                                        {{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($pastEdition->welcome_note ?: $pastEdition->intro)), 100) }}
                                    </p>
                                @endif
                                <a class="sm-card__link" href="{{ route('shadows-monthly.edition', $pastEdition->slug) }}">
                                    Read Edition <i class="fa-solid fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="sm-divider" aria-hidden="true"><span>❦</span></div>

    <section class="sm-section sm-section--library" id="library">
        <div class="sm-container">
            <div class="sm-section__head">
                <h2>Helpful Tips, Inspiration &amp; Stories</h2>
                <p>An article library of photography tips, printing advice, product guides, and community stories.</p>
            </div>

            <div class="sm-filters" role="list" id="sm-library-filters">
                <button type="button" class="sm-filter {{ !$activeCategory ? 'is-active' : '' }}" data-category="" aria-pressed="{{ !$activeCategory ? 'true' : 'false' }}">
                    <span class="sm-filter__icon"><i class="fa-solid fa-border-all" aria-hidden="true"></i></span>
                    All
                </button>
                @foreach ($categories as $category)
                    <button
                        type="button"
                        class="sm-filter {{ $activeCategory === $category->slug ? 'is-active' : '' }}"
                        data-category="{{ $category->slug }}"
                        data-category-name="{{ $category->name }}"
                        aria-pressed="{{ $activeCategory === $category->slug ? 'true' : 'false' }}"
                    >
                        <span class="sm-filter__icon"><i class="{{ $categoryIcons[$category->slug] ?? 'fa-regular fa-bookmark' }}" aria-hidden="true"></i></span>
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <div class="sm-card-grid" id="sm-library-grid">
                @forelse ($libraryBlogs as $value)
                    @php
                        $authorName = ($value->user->first_name ?? null)
                            ? trim($value->user->first_name . ' ' . ($value->user->last_name ?? ''))
                            : ($value->user->username ?? 'Terri Pangas');
                        $catSlug = optional($value->category)->slug;
                    @endphp
                    <article class="sm-card sm-card--magazine" data-category="{{ $catSlug }}">
                        <a href="{{ route('blog-detail', ['slug' => $value->slug]) }}" class="sm-card__media">
                            <img src="{{ $PageDataService->getBlogImageUrl($value->image) }}" alt="{{ $value->title }}">
                        </a>
                        <div class="sm-card__body">
                            <span class="sm-card__cat">
                                {{ $categoryIcons[$catSlug] ?? '' }}
                                {{ optional($value->category)->name ?? 'Helpful Information' }}
                            </span>
                            <h3>
                                <a href="{{ route('blog-detail', ['slug' => $value->slug]) }}">{{ $value->title }}</a>
                            </h3>
                            <div class="sm-card__meta">By {{ $authorName }} · {{ $value->updated_at->format('F d, Y') }}</div>
                            <p class="sm-card__excerpt">
                                {{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($value->description)), 120) }}
                            </p>
                            <a class="sm-card__link" href="{{ route('blog-detail', ['slug' => $value->slug]) }}">
                                Read Story <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </article>
                @empty
                @endforelse
            </div>
            <div class="sm-empty" id="sm-library-empty" hidden>
                No articles in this category yet.
            </div>
        </div>
    </section>

    <section class="sm-section sm-section--cta sm-newsletter-section">
        <div class="sm-container">
            <div class="sm-cta sm-newsletter-box">
                <h2>Never miss an edition.</h2>
                <p class="sm-newsletter-desc">Subscribe to Shadows Monthly for warm stories, printing tips, and family memories.</p>
                <div class="sm-newsletter-actions">
                    <button
                        type="button"
                        class="sm-newsletter-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#newsletter-modal"
                    >
                        Subscribe
                    </button>
                </div>
                <p class="sm-newsletter-privacy">We respect your privacy. Unsubscribe at any time.</p>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
$(function () {
    var $carousel = $('.sm-featured-carousel');
    if ($carousel.length && typeof $.fn.slick === 'function') {
        function refreshFeaturedCarousel() {
            if (!$carousel.hasClass('slick-initialized')) return;
            $carousel.find('.slick-slide').css('height', 'auto');
            $carousel.slick('setPosition');
        }

        $carousel.on('init reInit breakpoint setPosition', function () {
            $carousel.find('.slick-list').css('height', 'auto');
        });

        $carousel.slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            infinite: false,
            dots: true,
            arrows: true,
            adaptiveHeight: false,
            responsive: [
                { breakpoint: 992, settings: { slidesToShow: 2 } },
                { breakpoint: 640, settings: { slidesToShow: 1 } }
            ]
        });

        $carousel.find('img').on('load', refreshFeaturedCarousel);
        $(window).on('load', refreshFeaturedCarousel);
        setTimeout(refreshFeaturedCarousel, 50);
        setTimeout(refreshFeaturedCarousel, 300);
    }

    var $filters = $('#sm-library-filters');
    var $grid = $('#sm-library-grid');
    var $empty = $('#sm-library-empty');
    if (!$filters.length || !$grid.length) return;

    function applyLibraryFilter(category) {
        var visible = 0;
        $grid.find('.sm-card').each(function () {
            var cardCategory = ($(this).attr('data-category') || '').toString();
            var show = !category || cardCategory === category;
            $(this).toggle(show);
            if (show) visible += 1;
        });

        $filters.find('.sm-filter').each(function () {
            var isActive = ($(this).attr('data-category') || '') === (category || '');
            $(this).toggleClass('is-active', isActive).attr('aria-pressed', isActive ? 'true' : 'false');
        });

        if (visible === 0) {
            var name = $filters.find('.sm-filter.is-active').data('category-name');
            $empty.text(name
                ? 'No articles in “' + name + '” yet.'
                : 'No articles in the library yet.'
            ).prop('hidden', false);
        } else {
            $empty.prop('hidden', true);
        }

        var url = new URL(window.location.href);
        if (category) {
            url.searchParams.set('category', category);
        } else {
            url.searchParams.delete('category');
        }
        url.hash = 'library';
        window.history.replaceState({}, '', url.toString());
    }

    $filters.on('click', '.sm-filter', function (e) {
        e.preventDefault();
        applyLibraryFilter($(this).attr('data-category') || '');
    });

    var initial = @json($activeCategory ?: '');
    if (initial) {
        applyLibraryFilter(initial);
    }
});
</script>
@endsection
