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

    /* Hero Section */
    .v3-faq-hero {
        position: relative;
        background: linear-gradient(135deg, #527364 0%, #426354 55%, #354D40 100%);
        background-size: cover;
        background-position: center;
        border-bottom: 3px solid #E1B1BA;
        padding: 54px 24px 56px;
        text-align: center;
        color: #FFFFFF;
        overflow: hidden;
    }

    .v3-faq-hero--has-img::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(82, 115, 100, 0.82) 0%, rgba(53, 77, 64, 0.88) 100%);
        z-index: 0;
    }

    .v3-faq-hero-inner {
        position: relative;
        z-index: 1;
        max-width: 740px;
        margin: 0 auto;
    }

    .v3-faq-eyebrow {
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

    .v3-faq-hero h1 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: clamp(28px, 3.6vw, 42px);
        font-weight: 400;
        color: #FFFFFF !important;
        margin: 0 0 10px;
        line-height: 1.2;
    }

    .v3-faq-hero p {
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 15.5px;
        line-height: 1.6;
        color: #DCE7E0;
        margin: 0;
    }

    /* Main FAQ Section */
    .v3-faq-section {
        background: #FAF7F0;
        padding: 44px 0 72px;
        font-family: 'Figtree', 'DM Sans', sans-serif;
    }

    .v3-faq-container {
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
        padding: 0 clamp(24px, 5vw, 96px);
    }

    .v3-faq-group-card {
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 16px;
        padding: 28px 32px;
        margin-bottom: 24px;
        box-shadow: 0 10px 26px rgba(20, 26, 22, 0.04);
    }

    .v3-faq-group-card:last-child {
        margin-bottom: 0;
    }

    .v3-faq-group-title {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 24px;
        font-weight: 400;
        color: #1F4A37;
        margin: 0 0 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #ECE7DC;
        position: relative;
    }

    .v3-faq-group-title::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -1px;
        width: 52px;
        height: 2px;
        background: #426354;
    }

    /* Accordion Items */
    .v3-faq-section .accordion-item {
        background: #FFFFFF !important;
        border: 1px solid #E5E0D0 !important;
        border-radius: 12px !important;
        margin-bottom: 12px;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .v3-faq-section .accordion-item:last-child {
        margin-bottom: 0;
    }

    .v3-faq-section .accordion-item:hover {
        border-color: #C5D1C9 !important;
    }

    .v3-faq-section .accordion-header {
        margin: 0;
    }

    .v3-faq-section .accordion-button {
        font-family: 'Figtree', 'DM Sans', sans-serif !important;
        font-size: 15.5px !important;
        font-weight: 600 !important;
        line-height: 1.45 !important;
        color: #1F4A37 !important;
        background: #FAF7F0 !important;
        padding: 16px 20px !important;
        box-shadow: none !important;
        border: none !important;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .v3-faq-section .accordion-button:hover {
        background: #F5E7E9 !important;
        color: #1F4A37 !important;
    }

    .v3-faq-section .accordion-button:not(.collapsed) {
        background: #E9F2EC !important;
        color: #1F4A37 !important;
        border-bottom: 1px solid #D5E0D8 !important;
    }

    .v3-faq-section .accordion-button::after {
        filter: none !important;
        opacity: 0.8;
    }

    .v3-faq-section .accordion-body {
        padding: 18px 20px 20px !important;
        background: #FFFFFF !important;
        font-family: 'Figtree', 'DM Sans', sans-serif !important;
        font-size: 15px !important;
        line-height: 1.7 !important;
        color: #303632 !important;
    }

    .v3-faq-section .accordion-body p,
    .v3-faq-section .accordion-body li,
    .v3-faq-section .accordion-body span {
        color: #303632 !important;
        font-size: 15px !important;
        line-height: 1.7 !important;
    }

    .v3-faq-section .accordion-body p:last-child {
        margin-bottom: 0;
    }

    .v3-faq-section .accordion-body ul,
    .v3-faq-section .accordion-body ol {
        padding-left: 22px;
        margin: 8px 0 12px;
    }

    .v3-faq-section .accordion-body ul {
        list-style: disc !important;
    }

    .v3-faq-section .accordion-body ol {
        list-style: decimal !important;
    }

    .v3-faq-section .accordion-body li {
        display: list-item !important;
        margin-bottom: 5px;
    }

    .v3-faq-section .accordion-body a {
        color: #426354 !important;
        font-weight: 600;
        text-decoration: underline;
    }

    .v3-faq-section .accordion-body a:hover {
        color: #9C5363 !important;
    }

    @media (max-width: 767px) {
        .v3-faq-hero {
            padding: 34px 18px 38px;
        }

        .v3-faq-section {
            padding: 28px 0 52px;
        }

        .v3-faq-container {
            padding: 0 16px;
        }

        .v3-faq-group-card {
            padding: 20px 18px;
            border-radius: 14px;
            margin-bottom: 18px;
        }

        .v3-faq-group-title {
            font-size: 21px;
        }

        .v3-faq-section .accordion-button {
            font-size: 14.5px !important;
            padding: 14px 16px !important;
        }

        .v3-faq-section .accordion-body {
            padding: 14px 16px 16px !important;
            font-size: 14.5px !important;
        }
    }
</style>
@endsection

@section('content')
@php
    $faqBannerImg = $page_content['faqs_banner'] ?? null;
    if (is_array($faqBannerImg)) {
        $faqBannerImg = reset($faqBannerImg) ?: null;
    }
    $faqBannerUrl = null;
    if (!empty($faqBannerImg)) {
        if (preg_match('/^https?:\/\//i', $faqBannerImg)) {
            $faqBannerUrl = $faqBannerImg;
        } else {
            $normalizedFaqBanner = ltrim(str_replace('\\', '/', $faqBannerImg), '/');
            if (file_exists(public_path($normalizedFaqBanner))) {
                $faqBannerUrl = asset($normalizedFaqBanner);
            }
        }
    }
@endphp

<section class="v3-faq-hero {{ $faqBannerUrl ? 'v3-faq-hero--has-img' : '' }}" @if($faqBannerUrl) style="background-image: url('{{ $faqBannerUrl }}');" @endif>
    <div class="v3-faq-hero-inner">
        <span class="v3-faq-eyebrow">Help &amp; Information</span>
        <h1>{{ $page_content['faqs_banner_title'] ?? 'Frequently Asked Questions' }}</h1>
        <p>{{ $page_content['faqs_banner_subtitle'] ?? 'Answers to common questions about our printing process, ordering, shipping, and care.' }}</p>
    </div>
</section>

@php
    $globalIndex = 0;
@endphp

<section class="v3-faq-section">
    <div class="v3-faq-container">
        <div class="accordion" id="mainAccordion">
            @foreach($items as $groupIndex => $group)
                <div class="v3-faq-group-card">
                    <h2 class="v3-faq-group-title">{{ $group['main_heading'] }}</h2>

                    @foreach($group['faqs'] as $index => $item)
                        @php
                            $isFirst = $globalIndex === 0;
                        @endphp
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="heading{{ $globalIndex }}">
                                <button class="accordion-button {{ !$isFirst ? 'collapsed' : '' }}"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapse{{ $globalIndex }}"
                                        aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                                        aria-controls="collapse{{ $globalIndex }}">
                                    {{ $item['title'] }}
                                </button>
                            </h3>
                            <div id="collapse{{ $globalIndex }}"
                                 class="accordion-collapse collapse {{ $isFirst ? 'show' : '' }}"
                                 aria-labelledby="heading{{ $globalIndex }}"
                                 data-bs-parent="#mainAccordion">
                                <div class="accordion-body">
                                    {!! $item['content'] !!}
                                </div>
                            </div>
                        </div>
                        @php
                            $globalIndex++;
                        @endphp
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
