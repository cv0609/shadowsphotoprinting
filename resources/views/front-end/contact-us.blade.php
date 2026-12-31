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

    /* Banner */
    .v3-contact-banner {
        position: relative;
        min-height: 240px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 52px 16px;
        background-color: #354D40;
        background-image: url("{{ asset('assets/images/Shayona-Banner-Page-Banner-Contact-us.jpg') }}");
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        border-bottom: 3px solid #E1B1BA;
    }

    .v3-contact-banner::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(22, 34, 27, 0.68) 0%, rgba(22, 34, 27, 0.80) 100%);
    }

    .v3-contact-banner-inner {
        position: relative;
        z-index: 1;
        max-width: 720px;
        margin: 0 auto;
    }

    .v3-contact-eyebrow {
        display: inline-block;
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #DCE7E0;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 12px;
    }

    .v3-contact-banner h1 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 40px;
        font-weight: 400;
        color: #FFFFFF !important;
        margin: 0 0 10px 0;
        line-height: 1.18;
    }

    .v3-contact-banner p {
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 15.5px;
        color: #EAEFE9;
        margin: 0;
        line-height: 1.55;
    }

    /* Main Content */
    .v3-contact-section {
        background: #FAF7F0;
        padding: 48px 0 54px;
        font-family: 'Figtree', 'DM Sans', sans-serif;
    }

    .v3-contact-section .container-v3 {
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
        padding: 0 clamp(24px, 5vw, 96px);
    }

    .v3-contact-card {
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 14px;
        padding: 30px 34px;
        box-shadow: 0 10px 28px rgba(20, 26, 22, 0.05);
        height: 100%;
    }

    .v3-contact-divider {
        width: 56px;
        height: 3px;
        border-radius: 999px;
        background: #506B5B;
        margin-bottom: 16px;
    }

    .v3-contact-card h2 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 25px;
        font-weight: 400;
        color: #1F4A37;
        margin: 0;
        line-height: 1.25;
    }

    .v3-card-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .v3-card-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #E9F2EC;
        color: #354D40;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .v3-time-highlight {
        display: inline-flex;
        align-items: center;
        background: #E9F2EC;
        color: #1F4A37;
        font-weight: 700;
        padding: 1px 8px;
        border-radius: 6px;
        cursor: default;
        transition: background-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
    }

    .v3-time-highlight:hover {
        background: #DCE9E1;
        transform: scale(1.04);
        box-shadow: 0 4px 12px rgba(53, 77, 64, 0.14);
    }

    .v3-free-highlight {
        display: inline-flex;
        align-items: center;
        font-weight: 700;
        color: #1F4A37;
        border-radius: 6px;
        padding: 1px 4px;
        cursor: default;
        transition: background-color 0.25s ease, padding 0.25s ease, box-shadow 0.25s ease;
    }

    .v3-free-highlight:hover {
        background: #E9F2EC;
        padding: 1px 8px;
        box-shadow: 0 4px 10px rgba(53, 77, 64, 0.12);
    }

    .v3-inline-hover-icon {
        display: inline-block;
        max-width: 0;
        opacity: 0;
        overflow: hidden;
        font-size: 12px;
        color: #354D40;
        margin-right: 0;
        transition: max-width 0.25s ease, opacity 0.2s ease, margin-right 0.25s ease;
    }

    .v3-time-highlight:hover .v3-inline-hover-icon,
    .v3-free-highlight:hover .v3-inline-hover-icon {
        max-width: 18px;
        opacity: 1;
        margin-right: 5px;
    }

    .v3-contact-card h3 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 19px;
        font-weight: 400;
        color: #354D40;
        margin: 18px 0 8px 0;
    }

    .v3-contact-card p.subtitle {
        color: #303632;
        font-size: 15.5px;
        line-height: 1.7;
        margin: 0 0 12px 0;
    }

    .v3-contact-card p.subtitle:last-child {
        margin-bottom: 0;
    }

    .v3-rate-groups {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-top: 16px;
    }

    .v3-rate-box {
        background: #FAF7F0;
        border: 1px solid #ECE7DC;
        border-radius: 10px;
        padding: 18px 20px;
        transition: border-color 0.22s ease, box-shadow 0.22s ease;
    }

    .v3-rate-box h3 {
        margin: 0 0 12px 0;
        color: #1F4A37;
        font-size: 18px;
    }

    .v3-rate-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .v3-rate-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 8px;
        padding: 10px 14px;
        transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
    }

    .v3-rate-tier {
        font-size: 14px;
        font-weight: 600;
        color: #303632;
    }

    .v3-rate-badges {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .v3-rate-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 13px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        white-space: nowrap;
        transition: background-color 0.22s ease, border-color 0.22s ease, transform 0.22s ease, box-shadow 0.22s ease;
    }

    .v3-rate-badge-std {
        background: #E9F2EC;
        color: #1F4A37;
        border: 1px solid #C8D2CB;
    }

    .v3-rate-badge-exp {
        background: #FBEDF1;
        color: #354D40;
        border: 1px solid #E1B1BA;
    }

    @media (hover: hover) and (min-width: 768px) {
        .v3-rate-row:hover {
            transform: translateY(-2px);
            border-color: #506B5B;
            box-shadow: 0 6px 16px rgba(53, 77, 64, 0.10);
        }

        .v3-rate-row:hover .v3-rate-badge-std,
        .v3-rate-badge-std:hover {
            background: #D5E6DC;
            border-color: #506B5B;
            transform: scale(1.03);
        }

        .v3-rate-row:hover .v3-rate-badge-exp,
        .v3-rate-badge-exp:hover {
            background: #F7D9E2;
            border-color: #D494A1;
            transform: scale(1.03);
        }
    }

    .v3-policy-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
        margin-top: 24px;
    }

    /* Contact Info Heading & Cards */
    .v3-contact-help-head {
        text-align: center;
        margin: 40px 0 22px;
    }

    .v3-contact-help-head h3 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 24px;
        font-weight: 400;
        color: #1F4A37;
        margin: 0 0 6px 0;
    }

    .v3-contact-help-head p {
        font-size: 15px;
        color: #5E6862;
        margin: 0;
    }

    .v3-contact-info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: stretch;
        gap: 22px;
    }

    .v3-info-card {
        display: flex;
        align-items: center;
        gap: 16px;
        height: 100%;
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 15px;
        padding: 24px 26px;
        text-decoration: none !important;
        box-shadow: 0 10px 28px rgba(20, 26, 22, 0.05);
        transition: border-color 0.24s ease, transform 0.24s ease, box-shadow 0.24s ease;
    }

    .v3-info-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: #E9F2EC;
        color: #354D40;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
        transition: background-color 0.24s ease, color 0.24s ease;
    }

    .v3-info-icon i {
        transition: transform 0.24s ease;
    }

    .v3-info-card-fb .v3-info-icon {
        background: #DCE9E1;
        color: #1F4A37;
        font-size: 21px;
    }

    .v3-info-body h4 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 18px;
        font-weight: 400;
        color: #1F4A37;
        margin: 0 0 4px 0;
    }

    .v3-info-value {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 14.5px;
        color: #303632;
        font-weight: 500;
        word-break: break-word;
    }

    .v3-fb-arrow {
        font-size: 12px;
        color: #506B5B;
        opacity: 0;
        transform: translateX(-4px);
        transition: opacity 0.24s ease, transform 0.24s ease;
    }

    @media (hover: hover) and (min-width: 768px) {
        .v3-info-card:hover {
            border-color: #E1B1BA;
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(53, 77, 64, 0.12);
        }

        .v3-info-card-phone:hover .v3-info-icon i {
            transform: rotate(-12deg) scale(1.06);
        }

        .v3-info-card-email:hover .v3-info-icon i {
            transform: translateY(-2px) scale(1.08);
        }

        .v3-info-card-fb:hover .v3-info-icon i {
            transform: scale(1.08);
        }

        .v3-info-card-fb:hover .v3-fb-arrow {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Tablet & Mobile */
    @media (max-width: 991px) {
        .v3-rate-groups,
        .v3-policy-grid,
        .v3-contact-info-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767px) {
        .v3-contact-banner {
            min-height: 195px;
            padding: 36px 16px;
        }
        .v3-contact-banner h1 {
            font-size: 30px;
        }
        .v3-contact-section {
            padding: 28px 0 44px;
        }
        .v3-contact-section .container-v3 {
            padding: 0 16px;
        }
        .v3-contact-card {
            padding: 22px 18px;
            border-radius: 12px;
        }
        .v3-contact-card h2 {
            font-size: 21px;
        }
        .v3-rate-box {
            padding: 16px 14px;
        }
        .v3-rate-row {
            padding: 10px 12px;
        }
        .v3-contact-help-head {
            margin: 30px 0 18px;
        }
        .v3-contact-help-head h3 {
            font-size: 22px;
        }
        .v3-info-card {
            padding: 18px;
            border-radius: 12px;
        }
    }

    @media (max-width: 480px) {
        .v3-rate-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        .v3-rate-badge {
            font-size: 12.5px;
            padding: 4px 9px;
        }
    }
</style>
@endsection

@section('content')
@php
    $contactBannerImg = null;
    if (!empty($page_content['contact_us_banner'])) {
        $contactBannerImg = is_array($page_content['contact_us_banner'])
            ? reset($page_content['contact_us_banner'])
            : $page_content['contact_us_banner'];
    }
    $contactBannerUrl = $contactBannerImg
        ? asset($contactBannerImg)
        : asset('assets/images/Shayona-Banner-Page-Banner-Contact-us.jpg');
@endphp
<section class="v3-contact-banner" style="background-image: url('{{ $contactBannerUrl }}');">
    <div class="v3-contact-banner-inner">
        <span class="v3-contact-eyebrow">We’re Here to Help</span>
        <h1>{{ $page_content['contact_us_banner_title'] }}</h1>
        <p>Questions about your prints, shipping, or custom orders? Reach out to our Australian print studio.</p>
    </div>
</section>

<section class="v3-contact-section">
    <div class="container-v3">
        <!-- Shipping Rates -->
        <div class="v3-contact-card" id="shipping-delivery">
            <div class="v3-contact-divider"></div>
            <div class="v3-card-head">
                <span class="v3-card-icon" aria-hidden="true"><i class="fa-solid fa-truck-fast"></i></span>
                <h2>Flat-Rate Shipping Across Australia</h2>
            </div>
            <p class="subtitle">Wherever you are, we’re here to get your prints to you safely and simply.<br>
            Choose Standard or Express Post and let us do the rest.</p>

            <div class="v3-rate-groups">
                <div class="v3-rate-box">
                    <h3>Photo Prints &amp; Scrapbook Pages</h3>
                    <div class="v3-rate-list">
                        <div class="v3-rate-row">
                            <span class="v3-rate-tier">1–60 prints</span>
                            <div class="v3-rate-badges">
                                <span class="v3-rate-badge v3-rate-badge-std">$15.00 Standard</span>
                                <span class="v3-rate-badge v3-rate-badge-exp">$20.00 Express</span>
                            </div>
                        </div>
                        <div class="v3-rate-row">
                            <span class="v3-rate-tier">61–100 prints</span>
                            <div class="v3-rate-badges">
                                <span class="v3-rate-badge v3-rate-badge-std">$18.40 Standard</span>
                                <span class="v3-rate-badge v3-rate-badge-exp">$22.65 Express</span>
                            </div>
                        </div>
                        <div class="v3-rate-row">
                            <span class="v3-rate-tier">101+ prints</span>
                            <div class="v3-rate-badges">
                                <span class="v3-rate-badge v3-rate-badge-std">$22.60 Standard</span>
                                <span class="v3-rate-badge v3-rate-badge-exp">$30.21 Express</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="v3-rate-box">
                    <h3>Canvas, Photo Enlargements &amp; Posters</h3>
                    <div class="v3-rate-list">
                        <div class="v3-rate-row">
                            <span class="v3-rate-tier">Flat-rate (all sizes)</span>
                            <div class="v3-rate-badges">
                                <span class="v3-rate-badge v3-rate-badge-std">$22.60 Standard</span>
                                <span class="v3-rate-badge v3-rate-badge-exp">$30.21 Express</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Turnaround & Refunds -->
        <div class="v3-policy-grid">
            <div class="v3-contact-card">
                <div class="v3-contact-divider"></div>
                <div class="v3-card-head">
                    <span class="v3-card-icon" aria-hidden="true"><i class="fa-solid fa-box-open"></i></span>
                    <h2>{{ $page_content['shipping_policy_title'] }}</h2>
                </div>
                <p class="subtitle">We print your order within <span class="v3-time-highlight"><i class="fa-solid fa-truck-fast v3-inline-hover-icon" aria-hidden="true"></i>1–4 days</span>.<br>
                Delivery may take <span class="v3-time-highlight"><i class="fa-solid fa-truck-fast v3-inline-hover-icon" aria-hidden="true"></i>up to 14 days</span>, depending on your location.<br>
                If anything comes up during printing or delivery, we’ll let you know straight away.<br>
                You’ll receive tracking details once your parcel is on the way.</p>
            </div>

            <div class="v3-contact-card" id="refunds-reprints">
                <div class="v3-contact-divider"></div>
                <div class="v3-card-head">
                    <span class="v3-card-icon" aria-hidden="true"><i class="fa-solid fa-rotate-left"></i></span>
                    <h2>Refunds &amp; Reprints</h2>
                </div>
                <p class="subtitle">Because every print is custom-made to order, we’re unable to offer change-of-mind refunds.<br>
                However, if something arrives damaged or faulty, just send us an email with a photo.<br>
                If the issue is visible, we’ll reprint your image <span class="v3-free-highlight"><i class="fa-solid fa-circle-check v3-inline-hover-icon" aria-hidden="true"></i>free of charge</span> — if we stuff up, we pay for it!</p>
            </div>
        </div>

        <!-- Contact Channels -->
        <div class="v3-contact-help-head">
            <h3>We’re Always Happy to Help</h3>
            <p>Have a question? Get in touch with our friendly team.</p>
        </div>

        <div class="v3-contact-info-grid">
            <a href="tel:{{ preg_replace('/\s+/', '', $page_content['contact_us_number'] ?? '0266029424') }}" class="v3-info-card v3-info-card-phone">
                <div class="v3-info-icon" aria-hidden="true">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <div class="v3-info-body">
                    <h4>{{ $page_content['contact_us_today_title'] }}</h4>
                    <span class="v3-info-value">{{ $page_content['contact_us_number'] }}</span>
                </div>
            </a>

            <a href="mailto:{{ trim($page_content['email'] ?? 'shadowsphotoprinting@outlook.com') }}" class="v3-info-card v3-info-card-email">
                <div class="v3-info-icon" aria-hidden="true">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <div class="v3-info-body">
                    <h4>{{ $page_content['email_for_query_title'] }}</h4>
                    <span class="v3-info-value">{{ $page_content['email'] }}</span>
                </div>
            </a>

            <a href="https://www.facebook.com" target="_blank" rel="noopener" class="v3-info-card v3-info-card-fb">
                <div class="v3-info-icon" aria-hidden="true">
                    <i class="fa-brands fa-facebook-f"></i>
                </div>
                <div class="v3-info-body">
                    <h4>{{ $page_content['facebook_page_title'] }}</h4>
                    <span class="v3-info-value">
                        <span>Follow us on Facebook</span>
                        <i class="fa-solid fa-arrow-right v3-fb-arrow" aria-hidden="true"></i>
                    </span>
                </div>
            </a>
        </div>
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
    </script>
@endsection
