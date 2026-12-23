<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shadows Affordable Memories | Professional Prints. Surprisingly Low Prices.</title>
    <meta name="description" content="Australian photographic printing specialists for photographers, camera clubs and scrapbookers.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Figtree:wght@400;500;600;700&family=Marcellus&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <style>
        :root {
            --eucalyptus: #506B5B;
            --white: #FFFFFF;
            --charcoal: #303632;
            --dusty-pink: #E1B1BA;
            --warm-ivory: #FAF7F0;
            --pale-eucalyptus: #E3EAE4;
            --deep-eucalyptus: #354D40;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background-color: var(--white);
            color: var(--charcoal);
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }

        a {
            text-decoration: none;
            transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }

        .container-v3-header {
            width: 100%;
            max-width: 1380px;
            margin: 0 auto;
            padding: 0 32px;
        }

        .container-v3 {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Top Promo Strip */
        .v3-promo-bar {
            background-color: #FAF2F4;
            border-bottom: 1px solid rgba(225, 177, 186, 0.35);
            text-align: center;
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 500;
            color: var(--charcoal);
        }

        .v3-promo-bar a {
            color: var(--charcoal);
            border-bottom: 1px solid var(--dusty-pink);
            padding-bottom: 1px;
        }

        .v3-promo-bar a:hover {
            color: var(--eucalyptus);
            border-bottom-color: var(--eucalyptus);
        }

        /* Header */
        .v3-header {
            background-color: var(--white);
            border-bottom: 1px solid #EAECE9;
            box-shadow: 0 2px 10px rgba(48, 54, 50, 0.05);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .v3-header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 0;
            gap: 20px;
            position: relative;
        }

        .v3-logo-link {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
        }

        .v3-logo-brand-img {
            width: 100%;
            display: block;
            object-fit: contain;
            max-width: 160px;
        }

        .v3-nav {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }

        .v3-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 7px 11px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            color: var(--charcoal);
            position: relative;
            white-space: nowrap;
        }

        .v3-nav-link::after {
            content: "";
            position: absolute;
            left: 11px;
            right: 11px;
            bottom: 3px;
            height: 2px;
            background-color: var(--dusty-pink);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.2s ease;
        }

        .v3-nav-link:hover,
        .v3-nav-link:focus-visible {
            color: var(--eucalyptus);
            background-color: var(--pale-eucalyptus);
        }

        .v3-nav-link:hover::after,
        .v3-nav-link:focus-visible::after {
            transform: scaleX(1);
        }

        .v3-upload-btn {
            background-color: var(--eucalyptus);
            color: var(--white) !important;
            padding: 11px 22px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .v3-upload-btn:hover {
            background-color: var(--deep-eucalyptus);
            color: var(--white) !important;
        }

        .v3-nav-wrap {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .v3-mega-back-wrap {
            display: none;
        }

        .v3-mobile-toggle {
            display: none;
            background: var(--eucalyptus);
            color: var(--white);
            border: none;
            border-radius: 6px;
            padding: 8px 14px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        /* Mega Menu */
        .v3-mega-menu {
            display: none;
            position: absolute;
            left: 0;
            right: 0;
            top: 100%;
            background: var(--white);
            border: 1px solid #E2E6E1;
            border-top: 3px solid var(--dusty-pink);
            border-radius: 0 0 12px 12px;
            box-shadow: 0 20px 40px rgba(48, 54, 50, 0.12);
            padding: 24px 28px;
            z-index: 1050;
        }

        .v3-mega-menu.open {
            display: block;
        }

        .v3-mega-heading {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 700;
            color: var(--eucalyptus);
            border-bottom: 2px solid var(--pale-eucalyptus);
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .v3-mega-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .v3-mega-list li {
            margin-bottom: 5px;
        }

        .v3-mega-list a {
            display: inline-block;
            font-size: 14px;
            color: var(--charcoal);
            padding: 3px 6px;
            border-radius: 4px;
        }

        .v3-mega-list a:hover {
            color: var(--eucalyptus);
            background-color: var(--pale-eucalyptus);
            text-decoration: underline;
            text-decoration-color: var(--dusty-pink);
            text-underline-offset: 4px;
        }

        /* Main Hero Banner */
        .v3-hero {
            background-color: var(--eucalyptus);
            color: var(--white);
            padding: 50px 0 0;
        }

        .v3-hero-eyebrow {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 8px;
        }

        .v3-hero-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(52px, 3.9vw, 56px);
            font-weight: 400;
            line-height: 1.08;
            margin: 0 0 14px;
            letter-spacing: 0;
        }

        .v3-hero-title .line-white {
            display: block;
            color: #FAF9F5;
        }

        .v3-hero-title .line-pink {
            display: block;
            color: var(--dusty-pink);
        }

        .v3-hero-desc {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.9);
            max-width: 440px;
            margin-bottom: 16px;
            line-height: 1.55;
        }

        .v3-featured-prices {
            display: flex;
            flex-wrap: wrap;
            gap: 32px;
            margin-bottom: 18px;
        }

        .v3-price-item small {
            display: block;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 2px;
        }

        .v3-price-item strong {
            font-size: 24px;
            font-weight: 700;
            color: var(--white);
        }

        .v3-price-item strong span {
            font-size: 13px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.88);
            margin-left: 2px;
        }

        .v3-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .v3-btn-hero-white {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #FAF9F5;
            color: var(--deep-eucalyptus) !important;
            font-size: 14px;
            font-weight: 600;
            height: 54px;
            padding: 0 32px;
            border-radius: 4px;
            border: 1px solid #FAF9F5;
        }

        .v3-btn-hero-white:hover {
            background-color: var(--pale-eucalyptus);
            border-color: var(--pale-eucalyptus);
            color: var(--deep-eucalyptus) !important;
        }

        .v3-btn-hero-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: transparent;
            color: var(--white) !important;
            font-size: 14px;
            font-weight: 600;
            height: 54px;
            padding: 0 28px;
            border-radius: 4px;
            border: 1px solid rgba(255, 255, 255, 0.40);
        }

        .v3-btn-hero-outline:hover {
            background-color: var(--deep-eucalyptus);
            border-color: var(--deep-eucalyptus);
            color: var(--white) !important;
        }

        .v3-hero-media {
            display: flex;
            flex-direction: column;
            margin-top: 26px;
        }

        .v3-hero-img-frame {
            background: #F0EDE7;
            border-radius: 2px;
            overflow: hidden;
            box-shadow: 0 20px 44px rgba(0, 0, 0, 0.22);
        }

        .v3-hero-img-frame img {
            width: 100%;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .v3-hero-caption {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.85);
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.25);
        }

        /* Bottom Trust Bar inside Eucalyptus Hero */
        .v3-trust-bar {
            margin-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
            padding: 16px 0;
        }

        .v3-trust-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            text-align: center;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.92);
        }

        .v3-trust-grid div+div {
            border-left: 1px solid rgba(255, 255, 255, 0.18);
        }

        /* Welcome & Print Care Section */
        .v3-welcome-sec {
            background-color: var(--white);
            padding: 48px 0 42px;
        }

        .v3-welcome-eyebrow {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            line-height: 16px;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: #87374D;
            margin-bottom: 12px;
        }

        .v3-welcome-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(44px, 3.2vw, 46px);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0;
            color: #292725;
            max-width: 576px;
            margin: 0 0 18px;
        }

        .v3-welcome-sub {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            font-weight: 400;
            line-height: 26px;
            letter-spacing: 0;
            color: #363B35;
            max-width: 512px;
            margin: 0;
        }

        .v3-print-care-card {
            background-color: var(--eucalyptus);
            color: var(--white);
            border-radius: 14px;
            padding: 32px 36px;
        }

        .v3-care-eyebrow {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            line-height: 16px;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: #EFCCAD;
            margin-bottom: 14px;
        }

        .v3-care-text {
            font-size: 17px;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.90);
            margin-bottom: 14px;
        }

        .v3-care-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.16);
            margin: 18px 0 16px;
        }

        .v3-care-processing {
            font-size: 15.5px;
            font-weight: 600;
            color: var(--white);
            margin-bottom: 20px;
            line-height: 1.45;
        }

        .v3-care-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--white);
            color: var(--eucalyptus) !important;
            font-size: 14px;
            font-weight: 600;
            padding: 11px 24px;
            border-radius: 6px;
        }

        .v3-care-btn:hover {
            background-color: var(--pale-eucalyptus);
            color: var(--deep-eucalyptus) !important;
        }

        @media (max-width: 991px) {
            .v3-welcome-sec {
                padding: 36px 0;
            }

            .v3-print-care-card {
                padding: 24px 22px;
            }
        }

        /* Shop by Category Section */
        .v3-cat-sec {
            background-color: var(--white);
            padding: 0 0 56px;
        }

        .v3-cat-boundary {
            border-top: 1px solid #E2DDD3;
            padding-top: 44px;
        }

        .v3-cat-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            padding-bottom: 18px;
            border-bottom: 1px solid #E6E9E4;
            margin-bottom: 28px;
        }

        .v3-cat-eyebrow {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            line-height: 16px;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: #87374D;
            margin-bottom: 8px;
        }

        .v3-cat-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(44px, 3.2vw, 46px);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0;
            color: #292725;
            margin: 0;
        }

        .v3-cat-note {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.45;
            color: #55605A;
            max-width: 220px;
            margin: 0;
        }

        .v3-cat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
        }

        .v3-cat-card {
            background-color: var(--warm-ivory);
            border: 1px solid #EDE8DC;
            border-radius: 14px;
            min-height: 362px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .v3-cat-card.span-2 {
            grid-column: span 2;
        }

        .v3-cat-card:hover {
            background-color: var(--pale-eucalyptus);
            border-color: #C9D6CC;
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(48, 54, 50, 0.08);
        }

        .v3-cat-img-wrap {
            width: 100%;
            height: 244px;
            overflow: hidden;
            background: #EFECE4;
        }

        .v3-cat-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }

        .v3-cat-card:hover .v3-cat-img-wrap img {
            transform: scale(1.03);
        }

        .v3-cat-body {
            padding: 16px 20px 18px;
            display: flex;
            flex-direction: column;
            flex: 1;
            justify-content: space-between;
        }

        .v3-cat-num {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 11.5px;
            font-weight: 600;
            color: #7A827C;
            margin-bottom: 4px;
        }

        .v3-cat-name {
            font-family: 'Marcellus', Georgia, serif;
            font-size: 22px;
            font-weight: 400;
            color: #1F4A37;
            margin: 0 0 14px;
            line-height: 1.25;
        }

        .v3-cat-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .v3-cat-link-text {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: #87374D;
        }

        .v3-cat-arrow {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.75);
            color: var(--charcoal);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }

        .v3-cat-card:hover .v3-cat-arrow {
            background-color: var(--eucalyptus);
            color: var(--white);
            transform: translateX(2px);
        }

        @media (max-width: 1024px) {
            .v3-cat-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .v3-cat-card.span-2 {
                grid-column: span 1;
            }
        }

        @media (max-width: 767px) {
            .v3-cat-sec {
                padding: 36px 0 42px;
            }

            .v3-cat-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .v3-cat-note {
                max-width: 100%;
            }

            .v3-cat-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }

        /* Afterpay Strip Section */
        .v3-afterpay-sec {
            background-color: var(--white);
            padding: 0 0 46px;
        }

        .v3-afterpay-strip {
            background-color: #F2F5F2;
            border: 1px solid #E2DED6;
            border-radius: 6px;
            min-height: 90px;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .v3-afterpay-logo {
            height: 40px;
            width: auto;
            display: block;
            flex-shrink: 0;
        }

        .v3-afterpay-title {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: clamp(18px, 2.2vw, 24.8px);
            font-weight: 600;
            line-height: 1.3;
            color: #292725;
            margin: 0;
        }

        .v3-afterpay-sub {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            font-weight: 400;
            line-height: 1.65;
            letter-spacing: 0;
            color: #292725;
            margin: 2px 0 0;
        }

        @media (max-width: 576px) {
            .v3-afterpay-strip {
                text-align: center;
                gap: 12px;
                padding: 18px 16px;
            }
        }

        /* Design Your Prints Section */
        .v3-dyp-sec {
            background-color: var(--white);
            padding: 0 0 60px;
        }

        .v3-dyp-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(44px, 3.2vw, 46px);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0;
            color: #292725;
            margin: 0 0 14px;
        }

        .v3-dyp-sub {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            line-height: 1.55;
            color: #363B35;
            max-width: 470px;
            margin: 0 0 18px;
        }

        .v3-dyp-list {
            list-style: disc;
            padding-left: 20px;
            margin: 0 0 26px;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            color: #363B35;
            line-height: 1.7;
        }

        .v3-dyp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--eucalyptus);
            color: var(--white) !important;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 5px;
        }

        .v3-dyp-btn:hover {
            background-color: var(--deep-eucalyptus);
            color: var(--white) !important;
        }

        .v3-dyp-card {
            background-color: var(--warm-ivory);
            border: 1px solid #E6E1D6;
            border-radius: 8px;
            padding: 20px 22px;
            display: grid;
            grid-template-columns: 1.38fr 0.92fr;
            gap: 26px;
            align-items: center;
            max-width: 576px;
            margin-left: auto;
        }

        .v3-dyp-preview-box {
            perspective: 900px;
            overflow: hidden;
            border-radius: 4px;
            background: #EFECE4;
        }

        .v3-dyp-preview-img {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            display: block;
            border-radius: 4px;
            transform: rotateY(0deg);
            will-change: transform;
            transition: transform 0.12s ease-out;
        }

        .v3-dyp-card-eyebrow {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 500;
            line-height: 1.5;
            letter-spacing: 0.10em;
            text-transform: uppercase;
            color: #1F4A37;
            padding-bottom: 14px;
            border-bottom: 1px solid #E2DDD3;
            margin-bottom: 14px;
        }

        .v3-dyp-card-title {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            font-weight: 400;
            line-height: 1.65;
            letter-spacing: 0;
            color: #1F4A37;
            margin: 0 0 6px;
        }

        .v3-dyp-card-desc {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 500;
            color: #292725;
            line-height: 1.5;
            letter-spacing: 0;
            margin: 0 0 20px;
        }

        .v3-dyp-slider {
            -webkit-appearance: none;
            appearance: none;
            width: 100%;
            height: 4px;
            background: #D8D4C9;
            border-radius: 999px;
            outline: none;
            cursor: pointer;
        }

        .v3-dyp-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--eucalyptus);
            border: 2px solid var(--white);
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .v3-dyp-slider::-webkit-slider-thumb:hover {
            background: var(--deep-eucalyptus);
            transform: scale(1.1);
        }

        .v3-dyp-slider::-moz-range-thumb {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--eucalyptus);
            border: 2px solid var(--white);
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
            cursor: pointer;
        }

        @media (max-width: 1024px) {
            .v3-dyp-sec {
                padding: 44px 0 48px;
            }

            .v3-dyp-card {
                max-width: 100%;
                margin-left: 0;
                grid-template-columns: 1.25fr 1fr;
                gap: 22px;
                padding: 18px 20px;
            }
        }

        @media (max-width: 767px) {
            .v3-dyp-card {
                grid-template-columns: 1fr;
                gap: 18px;
                padding: 16px;
            }
        }

        /* Professional Photographers & Camera Clubs Section */
        .v3-pro-club-sec {
            background-color: var(--white);
            padding: 0 0 54px;
        }

        .v3-pc-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 32px;
        }

        .v3-pc-card {
            border-radius: 14px;
            padding: 34px 36px;
            min-height: 373px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .v3-pc-card.is-cream {
            background-color: #F7F1E6;
            color: var(--charcoal);
        }

        .v3-pc-card.is-green {
            background-color: var(--eucalyptus);
            color: var(--white);
        }

        .v3-pc-eyebrow {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .is-cream .v3-pc-eyebrow {
            color: #87374D;
        }

        .is-green .v3-pc-eyebrow {
            color: #EFCCAD;
        }

        .v3-pc-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(32px, 2.4vw, 36px);
            font-weight: 400;
            line-height: 1.18;
            letter-spacing: 0;
            margin: 0 0 14px;
        }

        .is-cream .v3-pc-title {
            color: #292725;
        }

        .is-green .v3-pc-title {
            color: #F5EEE2;
        }

        .v3-pc-desc {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            font-weight: 400;
            line-height: 24px;
            letter-spacing: 0;
            margin: 0 0 16px;
        }

        .is-cream .v3-pc-desc {
            color: #363B35;
        }

        .is-green .v3-pc-desc {
            color: #F5EEE2;
        }

        .v3-pc-list {
            list-style: disc;
            padding-left: 18px;
            margin: 0 0 24px;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 16px;
            font-weight: 400;
            line-height: 23px;
            letter-spacing: 0;
        }

        .v3-pc-list li {
            margin-bottom: 4px;
        }

        .is-cream .v3-pc-list {
            color: #363B35;
        }

        .is-green .v3-pc-list {
            color: #F5EEE2;
        }

        .v3-pc-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .v3-pc-btn-dark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--eucalyptus);
            color: var(--white) !important;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            height: 54px;
            padding: 0 26px;
            border-radius: 7px;
        }

        .v3-pc-btn-dark:hover {
            background-color: var(--deep-eucalyptus);
            color: var(--white) !important;
        }

        .v3-pc-btn-light {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #F7F1E6;
            color: var(--deep-eucalyptus) !important;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            height: 54px;
            padding: 0 26px;
            border-radius: 7px;
        }

        .v3-pc-btn-light:hover {
            background-color: var(--pale-eucalyptus);
            color: var(--deep-eucalyptus) !important;
        }

        .v3-pc-guide-link {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.92) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
            padding-bottom: 2px;
        }

        .v3-pc-guide-link:hover {
            color: var(--dusty-pink) !important;
            border-bottom-color: var(--dusty-pink);
        }

        @media (max-width: 991px) {
            .v3-pc-grid {
                gap: 20px;
            }

            .v3-pc-card {
                padding: 26px 24px;
                min-height: auto;
            }
        }

        @media (max-width: 767px) {
            .v3-pro-club-sec {
                padding: 36px 0 42px;
            }

            .v3-pc-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Scrapbook Printing Section */
        .v3-scrap-sec {
            background-color: var(--white);
            padding: 0 0 56px;
        }

        .v3-scrap-img {
            width: 100%;
            aspect-ratio: 558 / 418.5;
            object-fit: cover;
            display: block;
            border-radius: 6px;
        }

        .v3-scrap-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(44px, 3.2vw, 46px);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0;
            color: #292725;
            margin: 0 0 10px;
        }

        .v3-scrap-offer {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(28px, 2.2vw, 34px);
            font-weight: 400;
            line-height: 1.2;
            letter-spacing: 0;
            color: #A8415F;
            max-width: 496px;
            margin: 0 0 12px;
        }

        .v3-scrap-note {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14.5px;
            font-weight: 700;
            color: #292725;
            margin: 0 0 12px;
        }

        .v3-scrap-desc {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            line-height: 1.55;
            color: #55605A;
            max-width: 496px;
            margin: 0 0 24px;
        }

        .v3-scrap-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .v3-scrap-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--eucalyptus);
            color: var(--white) !important;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            padding: 13px 24px;
            border-radius: 5px;
        }

        .v3-scrap-btn:hover {
            background-color: var(--deep-eucalyptus);
            color: var(--white) !important;
        }

        .v3-scrap-link {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: var(--charcoal) !important;
            border-bottom: 1px solid #B5BCB7;
            padding-bottom: 2px;
        }

        .v3-scrap-link:hover {
            color: var(--eucalyptus) !important;
            border-bottom-color: var(--dusty-pink);
        }

        @media (max-width: 767px) {
            .v3-scrap-sec {
                padding: 36px 0 42px;
            }

            .v3-scrap-img {
                aspect-ratio: auto;
                height: auto;
            }
        }

        /* Shadows Monthly & Pro Circle Section */
        .v3-sm-pro-sec {
            background-color: var(--white);
            padding: 0 0 56px;
        }

        .v3-sm-eyebrow {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            line-height: 16px;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: #87374D;
            margin-bottom: 10px;
        }

        .v3-sm-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(44px, 3.2vw, 46px);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0;
            color: #292725;
            margin: 0 0 16px;
        }

        .v3-sm-text {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            font-weight: 400;
            line-height: 26px;
            color: #363B35;
            max-width: 520px;
            margin: 0 0 14px;
        }

        .v3-sm-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 22px;
        }

        .v3-sm-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--eucalyptus);
            color: var(--white) !important;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            height: 54px;
            padding: 0 26px;
            border-radius: 4px;
        }

        .v3-sm-btn-primary:hover {
            background-color: var(--deep-eucalyptus);
            color: var(--white) !important;
        }

        .v3-sm-btn-pink {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #FBEDF1;
            color: #1F4A37 !important;
            border: 1px solid #1F4A37;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            height: 54px;
            padding: 0 28px;
            border-radius: 4px;
        }

        .v3-sm-btn-pink:hover {
            background-color: var(--pale-eucalyptus);
            color: #1F4A37 !important;
        }

        .v3-pro-box {
            background-color: var(--eucalyptus);
            color: var(--white);
            padding: 36px 38px;
            border-radius: 0;
        }

        .v3-pro-eyebrow {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: #EFCCAD;
            margin-bottom: 10px;
        }

        .v3-pro-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(32px, 2.4vw, 36px);
            font-weight: 400;
            line-height: 1.18;
            letter-spacing: 0;
            color: var(--white);
            margin: 0 0 12px;
        }

        .v3-pro-desc {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.92);
            margin: 0 0 22px;
        }

        .v3-pro-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--white);
            color: #1F4A37 !important;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            height: 48px;
            padding: 0 24px;
            border-radius: 4px;
        }

        .v3-pro-btn:hover {
            background-color: var(--pale-eucalyptus);
            color: var(--deep-eucalyptus) !important;
        }

        .v3-sm-pro-grid {
            display: grid;
            grid-template-columns: 1fr 1px 1fr;
            gap: 36px;
            align-items: center;
        }

        .v3-newsletter-divider {
            width: 1px;
            height: 271px;
            background-color: #DCC2CA;
        }

        @media (max-width: 991px) {
            .v3-sm-pro-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .v3-newsletter-divider {
                display: none;
            }
        }

        @media (max-width: 767px) {
            .v3-sm-pro-sec {
                padding: 36px 0 42px;
            }

            .v3-pro-box {
                padding: 28px 24px;
            }
        }

        /* Meet the Shadows Family Section */
        .v3-family-sec {
            background-color: var(--white);
            padding: 0 0 58px;
        }

        .v3-family-eyebrow {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            line-height: 16px;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: #87374D;
            margin-bottom: 10px;
        }

        .v3-family-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(44px, 3.2vw, 46px);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0;
            color: #292725;
            margin: 0 0 18px;
        }

        .v3-family-text {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            font-weight: 400;
            line-height: 26px;
            letter-spacing: 0;
            color: #363B35;
            max-width: 506px;
            margin: 0 0 16px;
        }

        .v3-family-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--eucalyptus);
            color: var(--white) !important;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            height: 48px;
            padding: 0 24px;
            border-radius: 5px;
            margin-top: 10px;
        }

        .v3-family-btn:hover {
            background-color: var(--deep-eucalyptus);
            color: var(--white) !important;
        }

        .v3-family-mat {
            background-color: #FFFCF7;
            border: 1px solid #D9CBB8;
            border-radius: 12px;
            padding: 14px;
            max-width: 606px;
            margin-left: auto;
        }

        .v3-family-img {
            width: 100%;
            aspect-ratio: 578 / 423;
            object-fit: cover;
            border-radius: 5px;
            display: block;
        }

        @media (max-width: 991px) {
            .v3-family-mat {
                max-width: 100%;
                margin-left: 0;
            }
        }

        @media (max-width: 767px) {
            .v3-family-sec {
                padding: 38px 0 44px;
            }

            .v3-family-text {
                font-size: 16px;
                line-height: 1.6;
            }
        }

        /* Community Mural Section */
        .v3-mural-sec {
            background-color: var(--white);
            padding: 0 0 56px;
        }

        .v3-mural-img {
            width: 100%;
            max-width: 558px;
            aspect-ratio: 558 / 256;
            object-fit: cover;
            display: block;
            border-radius: 4px;
        }

        .v3-mural-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(44px, 3.2vw, 46px);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0;
            color: #292725;
            margin: 0 0 14px;
        }

        .v3-mural-subhead {
            font-family: 'Marcellus', Georgia, serif;
            font-size: 22px;
            font-weight: 400;
            line-height: 1.25;
            color: #1F4A37;
            margin: 18px 0 6px;
        }

        .v3-mural-text {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            font-weight: 400;
            line-height: 26px;
            color: #363B35;
            margin: 0;
        }

        .v3-mural-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 22px;
        }

        .v3-mural-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--eucalyptus);
            color: var(--white) !important;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            height: 48px;
            padding: 0 24px;
            border-radius: 4px;
        }

        .v3-mural-btn:hover {
            background-color: var(--deep-eucalyptus);
            color: var(--white) !important;
        }

        .v3-mural-link {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: var(--charcoal) !important;
            border-bottom: 1px solid #B5BCB7;
            padding-bottom: 2px;
        }

        .v3-mural-link:hover {
            color: var(--eucalyptus) !important;
            border-bottom-color: var(--dusty-pink);
        }

        @media (max-width: 991px) {
            .v3-mural-img {
                max-width: 100%;
            }
        }

        @media (max-width: 767px) {
            .v3-mural-sec {
                padding: 38px 0 44px;
            }

            .v3-mural-img {
                aspect-ratio: auto;
                height: auto;
            }
        }

        /* Customer Reviews Section */
        .v3-reviews-sec {
            background-color: var(--white);
            padding: 0 0 58px;
            text-align: center;
        }

        .v3-reviews-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(44px, 3.2vw, 46px);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0;
            color: #292725;
            margin: 0 0 14px;
        }

        .v3-reviews-sub {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            font-weight: 400;
            line-height: 26px;
            color: #363B35;
            max-width: 600px;
            margin: 0 auto 26px;
        }

        .v3-reviews-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .v3-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--eucalyptus);
            color: var(--white) !important;
            border: 1px solid var(--eucalyptus);
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            height: 54px;
            padding: 0 26px;
            border-radius: 4px;
        }

        .v3-btn-primary:hover {
            background-color: var(--deep-eucalyptus);
            border-color: var(--deep-eucalyptus);
            color: var(--white) !important;
        }

        .v3-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--white);
            color: var(--eucalyptus) !important;
            border: 1px solid var(--eucalyptus);
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            height: 54px;
            padding: 0 26px;
            border-radius: 4px;
        }

        .v3-btn-secondary:hover {
            background-color: var(--eucalyptus);
            border-color: var(--eucalyptus);
            color: var(--white) !important;
        }

        @media (max-width: 767px) {
            .v3-reviews-sec {
                padding: 40px 0 44px;
            }
        }

        /* Ordering Information Section */
        .v3-info-sec {
            background-color: var(--white);
            padding: 0 0 60px;
        }

        .v3-dyp-sec > .container-v3::before,
        .v3-pro-club-sec > .container-v3::before,
        .v3-scrap-sec > .container-v3::before,
        .v3-sm-pro-sec > .container-v3::before,
        .v3-family-sec > .container-v3::before,
        .v3-mural-sec > .container-v3::before,
        .v3-reviews-sec > .container-v3::before,
        .v3-info-sec > .container-v3::before {
            content: "";
            display: block;
            height: 1px;
            background-color: #ECEAE4;
            margin-bottom: 50px;
        }

        @media (max-width: 767px) {
            .v3-dyp-sec > .container-v3::before,
            .v3-pro-club-sec > .container-v3::before,
            .v3-scrap-sec > .container-v3::before,
            .v3-sm-pro-sec > .container-v3::before,
            .v3-family-sec > .container-v3::before,
            .v3-mural-sec > .container-v3::before,
            .v3-reviews-sec > .container-v3::before,
            .v3-info-sec > .container-v3::before {
                margin-bottom: 36px;
            }
        }

        .v3-info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px 44px;
        }

        .v3-info-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: 22px;
            font-weight: 400;
            line-height: 1.25;
            color: #000000;
            margin: 0 0 10px;
        }

        .v3-info-text {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17px;
            font-weight: 400;
            line-height: 25px;
            color: #363B35;
            margin: 0;
        }

        .v3-info-link {
            display: inline-block;
            margin-top: 10px;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14.5px;
            font-weight: 500;
            color: #1F4A37 !important;
            border-bottom: 1px solid #B5BCB7;
            padding-bottom: 2px;
        }

        .v3-info-link:hover {
            color: var(--eucalyptus) !important;
            border-bottom-color: var(--dusty-pink);
        }

        .v3-info-afterpay-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 24px;
            border-radius: 4px;
            background: #1F4A37;
            color: #B2FCE4;
            font-size: 13px;
            margin-bottom: 10px;
        }

        @media (max-width: 1024px) {
            .v3-info-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 32px 28px;
            }
        }

        @media (max-width: 767px) {
            .v3-info-sec {
                padding: 40px 0 44px;
            }
            .v3-info-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }
        }

        /* Footer Section */
        .v3-footer {
            background-color: var(--eucalyptus);
            color: rgba(255, 255, 255, 0.88);
            padding: 58px 0 34px;
        }

        .v3-footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1.2fr;
            gap: 36px;
        }

        .v3-footer-logo-wrap {
            display: inline-block;
            background: var(--white);
            padding: 8px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .v3-footer-logo {
            height: 60px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .v3-footer-about {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14.5px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.88);
            max-width: 280px;
            margin: 0 0 18px;
        }

        .v3-footer-social {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .v3-footer-social li {
            margin-bottom: 8px;
        }

        .v3-footer-social a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .v3-footer-social a i {
            width: 16px;
            text-align: center;
            font-size: 15px;
        }

        .v3-footer-heading {
            font-family: 'Marcellus', Georgia, serif;
            font-size: 19px;
            font-weight: 400;
            color: var(--white);
            margin: 0 0 14px;
        }

        .v3-footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .v3-footer-links li {
            margin-bottom: 8px;
        }

        .v3-footer a {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14.5px;
            color: rgba(255, 255, 255, 0.88) !important;
        }

        .v3-footer a:hover {
            color: var(--dusty-pink) !important;
            text-decoration: underline;
            text-decoration-color: var(--dusty-pink);
            text-underline-offset: 4px;
        }

        .v3-footer-contact {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14.5px;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.88);
        }

        .v3-footer-contact p {
            margin: 0 0 10px;
        }

        .v3-footer-bottom {
            margin-top: 40px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.78);
        }

        @media (max-width: 1024px) {
            .v3-footer-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 32px;
            }
        }

        @media (max-width: 576px) {
            .v3-footer {
                padding: 42px 0 28px;
            }
            .v3-footer-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }
        }

        /* Floating Up/Down Scroller */
        .v3-scroll-controls {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 1020;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .v3-scroll-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background-color: var(--eucalyptus);
            color: var(--white);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(48, 54, 50, 0.22);
            transition: background-color 0.2s ease, transform 0.2s ease, opacity 0.2s ease;
        }

        .v3-scroll-btn:hover {
            background-color: var(--deep-eucalyptus);
            transform: translateY(-2px);
        }

        .v3-scroll-btn.is-dimmed {
            opacity: 0.45;
        }

        @media (max-width: 767px) {
            .v3-scroll-controls {
                right: 14px;
                bottom: 14px;
                gap: 6px;
            }

            .v3-scroll-btn {
                width: 38px;
                height: 38px;
                font-size: 14px;
            }
        }

        /* Page-Load & Scroll Reveal Transitions */
        @keyframes v3HeroFadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .v3-hero .col-md-6:first-child {
            animation: v3HeroFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .v3-hero .v3-hero-media {
            animation: v3HeroFadeUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
        }

        .v3-hero .v3-trust-bar {
            animation: v3HeroFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        .v3-reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .v3-reveal.v3-in-view {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .v3-hero .col-md-6:first-child,
            .v3-hero .v3-hero-media,
            .v3-hero .v3-trust-bar {
                animation: none !important;
            }

            .v3-reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }

        @media (max-width: 1120px) {
            .v3-nav {
                gap: 2px;
            }

            .v3-nav-link {
                padding: 6px 8px;
                font-size: 13.5px;
            }
        }

        /* Tablet & Mobile Navigation (<= 1024px) */
        @media (max-width: 1024px) {

            .container-v3-header,
            .container-v3 {
                padding: 0 24px;
            }

            .v3-header-inner {
                padding: 6px 0;
            }

            .v3-logo-brand-img {
                height: 64px;
            }

            .v3-mobile-toggle {
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }

            .v3-nav-wrap {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                width: 100%;
                max-height: calc(100dvh - var(--v3-header-bottom, 108px) - 10px);
                overflow-y: auto;
                overscroll-behavior: contain;
                -webkit-overflow-scrolling: touch;
                z-index: 1055;
                background: var(--white);
                border-top: 1px solid #EAECE9;
                border-bottom: 2px solid var(--eucalyptus);
                border-radius: 0 0 12px 12px;
                padding: 16px 24px 20px;
                box-shadow: 0 18px 34px rgba(0, 0, 0, 0.14);
            }

            .v3-nav-wrap.open {
                display: block;
            }

            .v3-nav {
                flex-direction: column;
                align-items: stretch;
                gap: 4px;
            }

            .v3-nav-link {
                width: 100%;
                padding: 10px 12px;
                font-size: 15px;
            }

            .v3-upload-btn {
                margin-top: 12px;
                width: 100%;
                justify-content: center;
                padding: 12px 20px;
            }

            .v3-mega-back-wrap {
                display: block;
            }

            .v3-mega-menu {
                position: absolute;
                left: 0;
                right: 0;
                top: 100%;
                width: 100%;
                max-height: calc(100dvh - var(--v3-header-bottom, 108px) - 10px);
                overflow-y: auto;
                overscroll-behavior: contain;
                -webkit-overflow-scrolling: touch;
                z-index: 1060;
                padding: 18px 24px 24px;
                border-radius: 0 0 12px 12px;
                box-shadow: 0 18px 34px rgba(0, 0, 0, 0.14);
            }

            .v3-mega-heading {
                margin-bottom: 12px;
                padding-bottom: 8px;
            }

            .v3-mega-list li {
                margin-bottom: 7px;
            }
        }

        .v3-menu-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(30, 38, 33, 0.45);
            backdrop-filter: blur(2px);
            z-index: 1025;
        }

        .v3-menu-overlay.open {
            display: block;
        }

        /* Tablet Hero Optimization (768px - 1024px) */
        @media (min-width: 768px) and (max-width: 1024px) {
            .v3-hero {
                padding: 32px 0 0;
            }

            .v3-hero-row {
                align-items: center !important;
                --bs-gutter-x: 2rem;
                --bs-gutter-y: 1.5rem;
            }

            .v3-hero-eyebrow {
                margin-bottom: 6px;
            }

            .v3-hero-title {
                font-size: clamp(40px, 4.5vw, 46px);
                line-height: 1.08;
                margin-bottom: 12px;
            }

            .v3-welcome-title,
            .v3-cat-title,
            .v3-dyp-title,
            .v3-scrap-title,
            .v3-sm-title,
            .v3-family-title,
            .v3-mural-title,
            .v3-reviews-title {
                font-size: clamp(36px, 4vw, 42px);
                line-height: 1.1;
            }

            .v3-hero-desc {
                font-size: 14.5px;
                margin-bottom: 16px;
            }

            .v3-featured-prices {
                gap: 24px;
                margin-bottom: 18px;
            }

            .v3-price-item strong {
                font-size: 21px;
            }

            .v3-btn-hero-white,
            .v3-btn-hero-outline {
                height: 46px;
                padding: 0 20px;
                font-size: 13.5px;
            }

            .v3-hero-media {
                margin-top: 0;
            }

            .v3-hero-img-frame img {
                width: 100%;
                height: auto;
                max-height: none;
                object-fit: contain;
            }

            .v3-trust-bar {
                margin-top: 28px;
                padding: 14px 0;
            }

            .v3-trust-grid {
                grid-template-columns: repeat(3, 1fr);
                font-size: 12.5px;
            }
        }

        /* Mobile Hero (<= 767px) */
        @media (max-width: 767px) {

            .container-v3-header,
            .container-v3 {
                padding: 0 18px;
            }

            .v3-hero-media {
                margin: 0 auto;
                max-width: 100%;
                width: 100%;
            }

            .v3-hero {
                padding-top: 28px;
            }

            .v3-hero-title {
                font-size: clamp(36px, 8vw, 40px);
                line-height: 1.1;
            }

            .v3-welcome-title,
            .v3-cat-title,
            .v3-dyp-title,
            .v3-scrap-title,
            .v3-sm-title,
            .v3-family-title,
            .v3-mural-title,
            .v3-reviews-title {
                font-size: clamp(32px, 6.8vw, 36px);
                line-height: 1.12;
            }

            .v3-pc-title,
            .v3-pro-title {
                font-size: clamp(26px, 5.5vw, 30px);
                line-height: 1.2;
            }

            .v3-scrap-offer {
                font-size: clamp(24px, 5vw, 28px);
                line-height: 1.22;
            }

            .v3-cat-name,
            .v3-mural-subhead,
            .v3-info-title {
                font-size: 20px;
                line-height: 1.28;
            }

            .v3-hero-img-frame {
                width: 100%;
            }

            .v3-hero-img-frame img {
                width: 100%;
                max-width: 100%;
                height: auto;
                max-height: none;
                object-fit: contain;
                display: block;
                margin: 0 auto;
            }

            .v3-trust-bar {
                margin-top: 24px;
            }

            .v3-trust-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .v3-trust-grid div+div {
                border-left: none;
                border-top: 1px solid rgba(255, 255, 255, 0.16);
                padding-top: 10px;
            }
        }
    </style>
</head>

<body>

    <!-- Top Announcement Strip -->
    <div class="v3-promo-bar">
        <a href="{{ url('promotions') }}">New here? Get 10% off your first order</a>
    </div>

    <!-- Header & Navigation -->
    <header class="v3-header">
        <div class="container-v3-header">
            <div class="v3-header-inner">
                <a href="{{ url('/home-page-v3') }}" class="v3-logo-link">
                    <img src="{{ asset('assets/images/logo-shadows-v3.png') }}?v=3" alt="Shadows Affordable Memories - Community Art, History & Creative Gallery" class="v3-logo-brand-img">
                </a>

                <button type="button" class="v3-mobile-toggle" id="v3MobileToggle">
                    <i class="fa-solid fa-bars"></i> Menu
                </button>

                <div class="v3-nav-wrap" id="v3NavWrap">
                    <ul class="v3-nav">
                        <li><a href="{{ url('shop') }}" class="v3-nav-link">Photo Prints</a></li>
                        <li><a href="{{ url('get-a-quote') }}" class="v3-nav-link">Bulk Quotes</a></li>
                        <li><a href="#camera-clubs" class="v3-nav-link">Camera Clubs</a></li>
                        <li><a href="#photographers" class="v3-nav-link">Professional Photographers</a></li>
                        <li><a href="{{ url('shop') }}" class="v3-nav-link">Scrapbook Printing</a></li>
                        <li>
                            <a href="javascript:void(0);" class="v3-nav-link" id="v3MenuToggle">
                                Menu <i class="fa-solid fa-caret-down" style="font-size: 11px;"></i>
                            </a>
                        </li>
                        @auth
                        <li><a href="{{ url('my-account') }}" class="v3-nav-link">My Account</a></li>
                        @else
                        <li><a href="{{ url('login') }}" class="v3-nav-link">Login</a></li>
                        @endauth
                        <li><a href="{{ url('cart') }}" class="v3-nav-link">Cart</a></li>
                    </ul>

                    <a href="{{ route('design-your-prints') }}" class="v3-upload-btn">
                        Upload &amp; Order
                    </a>
                </div>

                <!-- Mega Menu Dropdown -->
                <div class="v3-mega-menu" id="v3MegaMenu">
                    <div class="v3-mega-back-wrap mb-3 pb-2 border-bottom">
                        <button type="button" id="v3MegaBackBtn" style="background: var(--pale-eucalyptus); color: var(--eucalyptus); border: none; border-radius: 6px; padding: 7px 14px; font-size: 13.5px; font-weight: 600; cursor: pointer;">
                            <i class="fa-solid fa-arrow-left me-1"></i> Back to Menu
                        </button>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="v3-mega-heading">Our Products</div>
                            <ul class="v3-mega-list">
                                <li><a href="{{ url('shop') }}">Canvas Prints</a></li>
                                <li><a href="{{ url('shop') }}">Photo Enlargements</a></li>
                                <li><a href="{{ url('shop') }}">Poster Prints</a></li>
                                <li><a href="{{ url('our-products/bulkprints') }}">Print Bundles</a></li>
                                <li><a href="{{ url('our-products/photos-for-sale') }}">Photos for Sale</a></li>
                                <li><a href="{{ url('contact-us') }}">Photo Restoration</a></li>
                                <li><a href="{{ url('our-products/hand-craft') }}">Handcrafted Gifts</a></li>
                                <li><a href="{{ url('our-products/gift-card') }}">Digital Gift Cards</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="v3-mega-heading">Our Community</div>
                            <ul class="v3-mega-list">
                                <li><a href="{{ route('shadows-monthly') }}">Shadows Monthly</a></li>
                                <li><a href="{{ route('shadows-pro-circle') }}">Shadows Pro Circle</a></li>
                                <li><a href="{{ url('more-info') }}">Community Art, History &amp; Creative Gallery</a></li>
                                <li><a href="{{ url('blogs') }}">Photography Blog</a></li>
                            </ul>
                            <div class="v3-mega-heading mt-3">Special Offers</div>
                            <ul class="v3-mega-list">
                                <li><a href="{{ url('promotions') }}">Current Promotions</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="v3-mega-heading">Help &amp; Information</div>
                            <ul class="v3-mega-list">
                                <li><a href="{{ url('photo-printing-guide') }}">Photo Printing Guide</a></li>
                                <li><a href="{{ url('faqs') }}">Frequently Asked Questions</a></li>
                                <li><a href="{{ url('contact-us') }}#shipping-delivery">Shipping &amp; Delivery</a></li>
                                <li><a href="{{ url('contact-us') }}#refunds-reprints">Refunds &amp; Reprints</a></li>
                                <li><a href="{{ url('get-a-quote') }}">Request a Custom Quote</a></li>
                                <li><a href="{{ url('get-a-quote') }}">Print Price Calculator</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="v3-mega-heading">About Shadows</div>
                            <ul class="v3-mega-list">
                                <li><a href="{{ url('more-info') }}">Meet the Shadows Family</a></li>
                                <li><a href="{{ url('more-info') }}">Our Story</a></li>
                                <li><a href="{{ url('contact-us') }}">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="v3-menu-overlay" id="v3MenuOverlay" aria-hidden="true"></div>

    <!-- Main Homepage Banner (Eucalyptus Leaf #506B5B) -->
    <section class="v3-hero">
        <div class="container-v3">
            <div class="row align-items-start g-5 v3-hero-row">
                <div class="col-md-6">
                    <div class="v3-hero-eyebrow">GLENREAGH / NSW</div>

                    <h1 class="v3-hero-title">
                        <span class="line-white">Professional</span>
                        <span class="line-white">Prints.</span>
                        <span class="line-pink">Surprisingly</span>
                        <span class="line-pink">Low Prices.</span>
                    </h1>

                    <p class="v3-hero-desc">
                        Australian photographic printing specialists for photographers, camera clubs and scrapbookers.
                    </p>

                    <div class="v3-featured-prices">
                        <div class="v3-price-item">
                            <small>18 &times; 12" photo prints</small>
                            <strong>$2.75<span>each</span></strong>
                        </div>
                        <div class="v3-price-item">
                            <small>12 &times; 12" scrapbook pages</small>
                            <strong>$2.00<span>each</span></strong>
                        </div>
                    </div>

                    <div class="v3-hero-actions">
                        <a href="{{ route('design-your-prints') }}" class="v3-btn-hero-white">
                            Upload Your Photos
                        </a>
                        <a href="{{ url('shop') }}" class="v3-btn-hero-outline">
                            View All Prices
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="v3-hero-media">
                        <div class="v3-hero-img-frame">
                            <img src="{{ asset('assets/images/hero-print-collection-v3.jpg') }}" alt="The print collection - Glenreagh, NSW">
                        </div>
                        <div class="v3-hero-caption">
                            <span>The print collection</span>
                            <span>Glenreagh, NSW</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trust Strip -->
            <div class="v3-trust-bar">
                <div class="v3-trust-grid">
                    <div>Every image individually checked</div>
                    <div>No automatic adjustments</div>
                    <div>Printed in-house in Glenreagh</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Welcome & Print Care Section -->
    <section class="v3-welcome-sec">
        <div class="container-v3">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="v3-welcome-eyebrow">GLENREAGH, NSW</div>
                    <h2 class="v3-welcome-title">Welcome to Shadows Affordable Memories</h2>
                    <p class="v3-welcome-sub">
                        A place for moments, memories and makers. We’re a small family-owned business in the country town of Glenreagh, NSW.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="v3-print-care-card">
                        <div class="v3-care-eyebrow">OUR PRINT CARE</div>
                        <p class="v3-care-text">
                            We personally check your images before printing and get in touch if something may affect quality. We don’t automatically edit, enhance or adjust your work.
                        </p>
                        <p class="v3-care-text mb-0">
                            All printing is done in-house, and canvas prints are individually printed, stretched and finished by hand.
                        </p>
                        <div class="v3-care-divider"></div>
                        <p class="v3-care-processing">
                            Standard processing time is 1–4 business days, with delivery additional.
                        </p>
                        <a href="{{ url('shop') }}" class="v3-care-btn">Shop now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shop by Category Section -->
    <section class="v3-cat-sec">
        <div class="container-v3">
            <div class="v3-cat-boundary">
                <div class="v3-cat-header">
                    <div>
                        <div class="v3-cat-eyebrow">PRINT COLLECTION</div>
                        <h2 class="v3-cat-title">Shop by Category</h2>
                    </div>
                    <p class="v3-cat-note">See current sizes and prices on each product page.</p>
                </div>

                <div class="v3-cat-grid">
                    <a href="{{ url('our-products/photo-prints') }}" class="v3-cat-card span-2">
                        <div class="v3-cat-img-wrap">
                            <img src="{{ asset('assets/images/cat-photo-prints-v3.jpg') }}?v=2" alt="Photo Prints" loading="lazy">
                        </div>
                        <div class="v3-cat-body">
                            <div>
                                <div class="v3-cat-num">01</div>
                                <h3 class="v3-cat-name">Photo Prints</h3>
                            </div>
                            <div class="v3-cat-footer">
                                <span class="v3-cat-link-text">View sizes and prices</span>
                                <span class="v3-cat-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>

                    <a href="{{ url('our-products/canvas-prints') }}" class="v3-cat-card">
                        <div class="v3-cat-img-wrap" style="background: #FFFFFF; padding: 8px;">
                            <img src="{{ asset('assets/images/cat-canvas-prints-v3.jpg') }}" alt="Canvas Prints" loading="lazy" style="object-fit: contain;">
                        </div>
                        <div class="v3-cat-body">
                            <div>
                                <div class="v3-cat-num">02</div>
                                <h3 class="v3-cat-name">Canvas Prints</h3>
                            </div>
                            <div class="v3-cat-footer">
                                <span class="v3-cat-link-text">View sizes and prices</span>
                                <span class="v3-cat-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>

                    <a href="{{ url('our-products/photo-enlargements') }}" class="v3-cat-card">
                        <div class="v3-cat-img-wrap" style="background: #FFFFFF; padding: 8px;">
                            <img src="{{ asset('assets/images/cat-photo-enlargements-v3.jpg') }}" alt="Photo Enlargements" loading="lazy" style="object-fit: contain;">
                        </div>
                        <div class="v3-cat-body">
                            <div>
                                <div class="v3-cat-num">03</div>
                                <h3 class="v3-cat-name">Photo Enlargements</h3>
                            </div>
                            <div class="v3-cat-footer">
                                <span class="v3-cat-link-text">View sizes and prices</span>
                                <span class="v3-cat-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>

                    <a href="{{ url('our-products/scrapbook-page-printing') }}" class="v3-cat-card">
                        <div class="v3-cat-img-wrap" style="background: #FFFFFF; padding: 8px;">
                            <img src="{{ asset('assets/admin/uploads/categories/Categories1.png-1718613762.png') }}" alt="Scrapbook Page Printing" loading="lazy" style="object-fit: contain;">
                        </div>
                        <div class="v3-cat-body">
                            <div>
                                <div class="v3-cat-num">04</div>
                                <h3 class="v3-cat-name">Scrapbook Page Printing</h3>
                            </div>
                            <div class="v3-cat-footer">
                                <span class="v3-cat-link-text">View sizes and prices</span>
                                <span class="v3-cat-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>

                    <a href="{{ url('our-products/poster-prints') }}" class="v3-cat-card">
                        <div class="v3-cat-img-wrap">
                            <img src="{{ asset('assets/images/cat-poster-prints-v3.jpg') }}" alt="Poster Prints" loading="lazy">
                        </div>
                        <div class="v3-cat-body">
                            <div>
                                <div class="v3-cat-num">05</div>
                                <h3 class="v3-cat-name">Poster Prints</h3>
                            </div>
                            <div class="v3-cat-footer">
                                <span class="v3-cat-link-text">View sizes and prices</span>
                                <span class="v3-cat-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>

                    <a href="{{ url('our-products/photos-for-sale') }}" class="v3-cat-card">
                        <div class="v3-cat-img-wrap">
                            <img src="{{ asset('assets/admin/uploads/categories/Blinky-2.jpg-1718685891.jpg') }}" alt="Photos For Sale" loading="lazy">
                        </div>
                        <div class="v3-cat-body">
                            <div>
                                <div class="v3-cat-num">06</div>
                                <h3 class="v3-cat-name">Photos For Sale</h3>
                            </div>
                            <div class="v3-cat-footer">
                                <span class="v3-cat-link-text">View sizes and prices</span>
                                <span class="v3-cat-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>

                    <a href="{{ url('our-products/gift-card') }}" class="v3-cat-card">
                        <div class="v3-cat-img-wrap">
                            <img src="{{ asset('assets/images/cat-gift-cards-v3.jpg') }}" alt="Gift Cards" loading="lazy">
                        </div>
                        <div class="v3-cat-body">
                            <div>
                                <div class="v3-cat-num">07</div>
                                <h3 class="v3-cat-name">Gift Cards</h3>
                            </div>
                            <div class="v3-cat-footer">
                                <span class="v3-cat-link-text">View sizes and prices</span>
                                <span class="v3-cat-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>

                    <a href="{{ url('our-products/hand-craft') }}" class="v3-cat-card span-2">
                        <div class="v3-cat-img-wrap">
                            <img src="{{ asset('assets/images/cat-handcrafted-v3.jpg') }}" alt="Handcrafted" loading="lazy">
                        </div>
                        <div class="v3-cat-body">
                            <div>
                                <div class="v3-cat-num">08</div>
                                <h3 class="v3-cat-name">Handcrafted</h3>
                            </div>
                            <div class="v3-cat-footer">
                                <span class="v3-cat-link-text">View sizes and prices</span>
                                <span class="v3-cat-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>

                    <a href="{{ url('our-products/print-bundles-for-every-occasion') }}" class="v3-cat-card span-2">
                        <div class="v3-cat-img-wrap">
                            <img src="{{ asset('assets/images/cat-print-bundles-v3.jpg') }}" alt="Print Bundles for Every Occasion" loading="lazy">
                        </div>
                        <div class="v3-cat-body">
                            <div>
                                <div class="v3-cat-num">09</div>
                                <h3 class="v3-cat-name">Print Bundles for Every Occasion</h3>
                            </div>
                            <div class="v3-cat-footer">
                                <span class="v3-cat-link-text">View sizes and prices</span>
                                <span class="v3-cat-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Afterpay Strip Section -->
    <section class="v3-afterpay-sec">
        <div class="container-v3">
            <div class="v3-afterpay-strip">
                <img src="{{ asset('assets/images/afterpay-badge-v3.png') }}" alt="Afterpay" class="v3-afterpay-logo">
                <div>
                    <p class="v3-afterpay-title">Pay in 4 with Afterpay.</p>
                    <p class="v3-afterpay-sub">Late fees, eligibility criteria and T&amp;Cs apply.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Design Your Prints Section -->
    <section class="v3-dyp-sec">
        <div class="container-v3">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <h2 class="v3-dyp-title">Design Your Prints</h2>
                    <p class="v3-dyp-sub">
                        Check your photographs before you order. Upload, crop and preview them first.
                    </p>
                    <ul class="v3-dyp-list">
                        <li>Automatic resolution and aspect ratio checks</li>
                        <li>Quality ratings and low-resolution warnings</li>
                        <li>Crop and adjust tools</li>
                        <li>Interactive 3D canvas previews</li>
                    </ul>
                    <a href="{{ route('design-your-prints') }}" class="v3-dyp-btn">Start designing</a>
                </div>
                <div class="col-lg-6">
                    <div class="v3-dyp-card">
                        <div class="v3-dyp-preview-box">
                            <img src="{{ asset('assets/images/canvas-preview-v3.jpg') }}" alt="Interactive 3D Canvas Preview" class="v3-dyp-preview-img" id="v3CanvasPreviewImg" loading="lazy">
                        </div>
                        <div>
                            <div class="v3-dyp-card-eyebrow">CANVAS PREVIEW</div>
                            <h3 class="v3-dyp-card-title">Turn the canvas</h3>
                            <p class="v3-dyp-card-desc">See the canvas from another angle.</p>
                            <input type="range" min="0" max="100" step="1" value="50" class="v3-dyp-slider" id="v3CanvasTiltSlider" aria-label="Turn the canvas preview">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Professional Photographers & Camera Clubs Section -->
    <section class="v3-pro-club-sec" id="photographers">
        <div class="container-v3">
            <div class="v3-pc-grid">
                <div class="v3-pc-card is-cream">
                    <div>
                        <div class="v3-pc-eyebrow">01 / PROFESSIONAL PRINTING</div>
                        <h3 class="v3-pc-title">Professional Photographers</h3>
                        <p class="v3-pc-desc">
                            Printed by photographers who understand photography. Our calibrated Epson SureLab D3000 and D860 printers apply the appropriate ICC colour profile for accurate, consistent colour.
                        </p>
                        <ul class="v3-pc-list">
                            <li>Professional lustre photographic paper</li>
                            <li>No automatic corrections, enhancements or upscaling</li>
                            <li>Individual bulk quotes on request</li>
                        </ul>
                    </div>
                    <div class="v3-pc-actions">
                        <a href="{{ url('get-a-quote') }}" class="v3-pc-btn-dark">Request a bulk quote</a>
                    </div>
                </div>

                <div class="v3-pc-card is-green" id="camera-clubs">
                    <div>
                        <div class="v3-pc-eyebrow">02 / CLUB &amp; COMPETITION</div>
                        <h3 class="v3-pc-title">Camera Clubs</h3>
                        <p class="v3-pc-desc">
                            Club and competition printing handled with the same care as our own work. Tell us sizes, quantities and your deadline, and we’ll quote your job individually.
                        </p>
                        <ul class="v3-pc-list">
                            <li>Camera club printing</li>
                            <li>Competition prints</li>
                            <li>Images checked before printing</li>
                        </ul>
                    </div>
                    <div class="v3-pc-actions">
                        <a href="{{ url('get-a-quote') }}" class="v3-pc-btn-light">Get a club quote</a>
                        <a href="{{ url('photo-printing-guide') }}" class="v3-pc-guide-link">Colour and file guide</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Scrapbook Printing Section -->
    <section class="v3-scrap-sec" id="scrapbook-printing">
        <div class="container-v3">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <img src="{{ asset('assets/images/scrapbook-prints-v3.png') }}" alt="Digital Scrapbook Printing" class="v3-scrap-img" loading="lazy">
                </div>
                <div class="col-lg-6">
                    <h2 class="v3-scrap-title">Scrapbook Printing</h2>
                    <p class="v3-scrap-offer">40 Digital Scrapbook Pages for $80</p>
                    <p class="v3-scrap-note">Album not included.</p>
                    <p class="v3-scrap-desc">
                        Your finished layouts, printed on professional lustre paper with no automatic adjustments. Available page sizes: 6&times;8, 8&times;8, 9&times;12, 10&times;10 and 12&times;12 inches.
                    </p>
                    <div class="v3-scrap-actions">
                        <a href="{{ url('shop') }}" class="v3-scrap-btn">Print scrapbook pages</a>
                        <a href="{{ url('photo-printing-guide') }}" class="v3-scrap-link">Canva and pixel settings</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shadows Monthly & Shadows Pro Circle Section -->
    <section class="v3-sm-pro-sec">
        <div class="container-v3">
            <div class="v3-sm-pro-grid">
                <div>
                    <div class="v3-sm-eyebrow">FROM THE STUDIO</div>
                    <h2 class="v3-sm-title">Shadows Monthly</h2>
                    <p class="v3-sm-text">
                        Turn the photos on your phone into memories you can hold. Each month: display ideas, scrapbooking inspiration, printing tips, gallery news and Joblin’s Corner with Joblin, Mr Bojangles and Mack.
                    </p>
                    <p class="v3-sm-text mb-0">
                        Subscribers receive an exclusive monthly offer.
                    </p>
                    <div class="v3-sm-actions">
                        <a href="{{ route('shadows-monthly') }}" class="v3-sm-btn-primary">Read Shadows Monthly</a>
                        <a href="{{ route('shadows-monthly') }}" class="v3-sm-btn-pink">Subscribe to newsletter</a>
                    </div>
                </div>
                <div class="v3-newsletter-divider" aria-hidden="true"></div>
                <div>
                    <div class="v3-pro-box">
                        <div class="v3-pro-eyebrow">FOR PHOTOGRAPHERS</div>
                        <h3 class="v3-pro-title">Shadows Pro Circle</h3>
                        <p class="v3-pro-desc">
                            For photographers who print with us: earn Shutter Bucks and receive exclusive offers.
                        </p>
                        <a href="{{ route('shadows-pro-circle') }}" class="v3-pro-btn">Join the Pro Circle</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Meet the Shadows Family Section -->
    <section class="v3-family-sec" id="meet-family">
        <div class="container-v3">
            <div class="row align-items-end g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="v3-family-eyebrow">THE PEOPLE BEHIND THE PRINTS</div>
                    <h2 class="v3-family-title">Meet the Shadows Family</h2>
                    <p class="v3-family-text">
                        Hello, we’re Terri and Alysha, the friendly faces behind Shadows Affordable Memories.
                    </p>
                    <p class="v3-family-text">
                        Our journey began in 2022 with Shadows Photo Printing and a simple goal of making quality photo printing affordable for everyone. Since then we’ve grown to include our Community Art, History &amp; Creative Gallery in Glenreagh.
                    </p>
                    <p class="v3-family-text mb-0">
                        And of course there’s Joblin, our Australian Bulldog, who seems to think she’s running the business!
                    </p>
                    <a href="{{ url('more-info') }}" class="v3-family-btn">Learn more about us</a>
                </div>
                <div class="col-lg-6">
                    <div class="v3-family-mat">
                        <img src="{{ asset('assets/images/meet-family-shadow-v3.png') }}" alt="Shadow - Shadows Affordable Memories" class="v3-family-img" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Community Mural Section -->
    <section class="v3-mural-sec" id="gallery">
        <div class="container-v3">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <img src="{{ asset('assets/images/shadow-client-img.png') }}" alt="Shadows Affordable Memories Community Mural in Glenreagh" class="v3-mural-img" loading="lazy">
                </div>
                <div class="col-lg-6">
                    <h2 class="v3-mural-title">A mural that tells our story</h2>
                    <p class="v3-mural-text">
                        Our shopfront mural celebrates Glenreagh’s timber heritage, steam trains, rail tunnel and community. It also pays tribute to Shadow, our much-loved Staffy, whose name lives on in our business.
                    </p>

                    <h3 class="v3-mural-subhead">Community Art, History &amp; Creative Gallery</h3>
                    <p class="v3-mural-text">
                        Original artwork, photography, handmade clothing, woodwork, leatherwork and gifts from local makers. Every purchase supports them. Local artist or creator? We’d love to show your work.
                    </p>

                    <h3 class="v3-mural-subhead">Photography Blog</h3>
                    <p class="v3-mural-text">
                        Articles and printing advice from our workshop.
                    </p>

                    <div class="v3-mural-actions">
                        <a href="{{ url('contact-us') }}" class="v3-mural-btn">Contact us about the gallery</a>
                        <a href="{{ url('blogs') }}" class="v3-mural-link">Read the blog</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Customer Reviews Section -->
    <section class="v3-reviews-sec">
        <div class="container-v3">
            <h2 class="v3-reviews-title">What our customers say</h2>
            <p class="v3-reviews-sub">
                We love hearing from our customers and appreciate everyone who shares their experience with the Shadows Family.
            </p>
            <div class="v3-reviews-actions">
                <a href="https://www.google.com/search?q=Shadows+Affordable+Memories+Glenreagh+Reviews" target="_blank" rel="noopener noreferrer" class="v3-btn-primary">Read our Google reviews</a>
                <a href="https://www.google.com/search?q=Shadows+Affordable+Memories+Glenreagh+Review" target="_blank" rel="noopener noreferrer" class="v3-btn-secondary">Leave a review</a>
            </div>
        </div>
    </section>

    <!-- Ordering Information Section -->
    <section class="v3-info-sec">
        <div class="container-v3">
            <div class="v3-info-grid">
                <div>
                    <h3 class="v3-info-title">Printed In-House with Pride</h3>
                    <p class="v3-info-text">
                        Australian made. Photo and canvas prints are printed, checked and packed by our family in Glenreagh, never outsourced.
                    </p>
                </div>

                <div>
                    <h3 class="v3-info-title">Our Promise</h3>
                    <p class="v3-info-text">
                        Whether it’s one photograph or years of family memories, we’ll treat your work with the same care and respect as our own.
                    </p>
                </div>

                <div>
                    <h3 class="v3-info-title">Helpful Tips &amp; Inspiration</h3>
                    <p class="v3-info-text">
                        Image quality, sizes, colour, cropping and borders.
                    </p>
                    <a href="{{ url('photo-printing-guide') }}" class="v3-info-link">Photo Printing Guide</a>
                </div>

                <div>
                    <h3 class="v3-info-title">Photo Restoration</h3>
                    <p class="v3-info-text">
                        Preserve faded or damaged family photographs.
                    </p>
                    <a href="{{ url('contact-us') }}" class="v3-info-link">Ask about restoration</a>
                </div>

                <div>
                    <h3 class="v3-info-title">Custom Size</h3>
                    <p class="v3-info-text">
                        Can’t find your print size? We’ll reply with availability and pricing.
                    </p>
                    <a href="{{ url('get-a-quote') }}" class="v3-info-link">Get a quote</a>
                </div>

                <div>
                    <h3 class="v3-info-title">Afterpay</h3>
                    <div class="v3-info-afterpay-icon" aria-hidden="true">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <p class="v3-info-text">
                        Pay in 4 interest-free instalments. Late fees, eligibility criteria and T&amp;Cs apply. Australian Credit Licence 527911.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer & Contact Section -->
    <footer class="v3-footer">
        <div class="container-v3">
            <div class="v3-footer-grid">
                <div>
                    <a href="{{ url('/home-page-v3') }}" class="v3-footer-logo-wrap">
                        <img src="{{ asset('assets/images/logo-shadows-v3.png') }}?v=3" alt="Shadows Affordable Memories" class="v3-footer-logo">
                    </a>
                    <p class="v3-footer-about">
                        Family owned in Glenreagh NSW.<br>
                        Printing and delivering across Australia and New Zealand.
                    </p>
                    <ul class="v3-footer-social">
                        <li><a href="https://www.facebook.com/PhotoPrintingShadowsCommunityHub" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i> Facebook</a></li>
                        <li><a href="https://www.instagram.com/shadowsphotoprinting/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i> Instagram</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="v3-footer-heading">Products</h4>
                    <ul class="v3-footer-links">
                        <li><a href="{{ url('shop') }}">Order Photo Prints</a></li>
                        <li><a href="{{ url('shop') }}">Scrapbook Printing</a></li>
                        <li><a href="{{ url('shop') }}">Canvas Prints</a></li>
                        <li><a href="{{ route('design-your-prints') }}">Design Your Prints</a></li>
                        <li><a href="{{ url('shop') }}">All Products</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="v3-footer-heading">Customer care</h4>
                    <ul class="v3-footer-links">
                        <li><a href="{{ url('faqs') }}">Help &amp; FAQs</a></li>
                        <li><a href="{{ url('contact-us') }}#shipping-delivery">Shipping &amp; Delivery</a></li>
                        <li><a href="{{ url('contact-us') }}#refunds-reprints">Returns &amp; Quality</a></li>
                        <li><a href="{{ url('get-a-quote') }}">Custom Quote</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="v3-footer-heading">Visit &amp; contact</h4>
                    <div class="v3-footer-contact">
                        <p>
                            21 Boundary Street, Glenreagh NSW 2450<br>
                            Free in-store collection
                        </p>
                        <p>
                            <a href="tel:+61266029424">+61 2 6602 9424</a><br>
                            <a href="mailto:shadowsphotoprinting@outlook.com">shadowsphotoprinting@outlook.com</a>
                        </p>
                        <p class="mb-0">
                            Mon&ndash;Fri 9:00 am &ndash; 4:30 pm<br>
                            Online orders 24/7
                        </p>
                    </div>
                </div>
            </div>

            <div class="v3-footer-bottom">
                &copy; {{ date('Y') }} Shadows Affordable Memories. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Floating Up / Down Scroller -->
    <div class="v3-scroll-controls" aria-label="Page scroll controls">
        <button type="button" class="v3-scroll-btn" id="v3ScrollUpBtn" title="Scroll to top" aria-label="Scroll to top">
            <i class="fa-solid fa-chevron-up" aria-hidden="true"></i>
        </button>
        <button type="button" class="v3-scroll-btn" id="v3ScrollDownBtn" title="Scroll to bottom" aria-label="Scroll to bottom">
            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
        </button>
    </div>

    <script>
        (function() {
            var header = document.querySelector('.v3-header');
            var mobileToggle = document.getElementById('v3MobileToggle');
            var navWrap = document.getElementById('v3NavWrap');
            var menuToggle = document.getElementById('v3MenuToggle');
            var megaMenu = document.getElementById('v3MegaMenu');
            var megaBackBtn = document.getElementById('v3MegaBackBtn');
            var overlay = document.getElementById('v3MenuOverlay');

            function updateHeaderBottom() {
                if (!header) return;
                var rect = header.getBoundingClientRect();
                document.documentElement.style.setProperty('--v3-header-bottom', Math.max(0, Math.round(rect.bottom)) + 'px');
            }

            function syncOverlay() {
                if (!overlay) return;
                var anyOpen = (navWrap && navWrap.classList.contains('open')) ||
                    (megaMenu && megaMenu.classList.contains('open'));
                if (window.innerWidth <= 1024 && anyOpen) {
                    updateHeaderBottom();
                    overlay.classList.add('open');
                } else {
                    overlay.classList.remove('open');
                }
            }

            function closeAllMenus() {
                if (navWrap) navWrap.classList.remove('open');
                if (megaMenu) megaMenu.classList.remove('open');
                if (overlay) overlay.classList.remove('open');
            }

            if (megaBackBtn && megaMenu && navWrap) {
                megaBackBtn.addEventListener('click', function() {
                    megaMenu.classList.remove('open');
                    navWrap.classList.add('open');
                    syncOverlay();
                });
            }

            if (mobileToggle && navWrap) {
                mobileToggle.addEventListener('click', function() {
                    if (megaMenu) megaMenu.classList.remove('open');
                    navWrap.classList.toggle('open');
                    syncOverlay();
                });
            }

            if (menuToggle && megaMenu) {
                menuToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (window.innerWidth <= 1024 && navWrap) {
                        navWrap.classList.remove('open');
                    }
                    megaMenu.classList.toggle('open');
                    syncOverlay();
                });

                document.addEventListener('click', function(e) {
                    if (!megaMenu.contains(e.target) && !menuToggle.contains(e.target)) {
                        megaMenu.classList.remove('open');
                        syncOverlay();
                    }
                });
            }

            if (overlay) {
                overlay.addEventListener('click', closeAllMenus);
            }

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeAllMenus();
                }
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth > 1024) {
                    if (navWrap) navWrap.classList.remove('open');
                    if (overlay) overlay.classList.remove('open');
                } else {
                    syncOverlay();
                }
            });

            var tiltSlider = document.getElementById('v3CanvasTiltSlider');
            var tiltImg = document.getElementById('v3CanvasPreviewImg');
            if (tiltSlider && tiltImg) {
                var applyCanvasTilt = function(val) {
                    var pct = Math.max(0, Math.min(100, Number(val)));
                    var deg = ((pct - 50) / 50) * 16;
                    var scale = 1 - (Math.abs(deg) / 16) * 0.05;
                    tiltImg.style.transform = 'perspective(900px) rotateY(' + deg.toFixed(2) + 'deg) scale(' + scale.toFixed(3) + ')';
                };
                applyCanvasTilt(tiltSlider.value);
                tiltSlider.addEventListener('input', function() {
                    applyCanvasTilt(this.value);
                });
                tiltSlider.addEventListener('change', function() {
                    applyCanvasTilt(this.value);
                });
            }

            var scrollUpBtn = document.getElementById('v3ScrollUpBtn');
            var scrollDownBtn = document.getElementById('v3ScrollDownBtn');
            if (scrollUpBtn && scrollDownBtn) {
                var syncScrollBtns = function() {
                    var scrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
                    var maxScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
                    scrollUpBtn.classList.toggle('is-dimmed', scrollTop < 80);
                    scrollDownBtn.classList.toggle('is-dimmed', scrollTop >= maxScroll - 80);
                };
                scrollUpBtn.addEventListener('click', function() {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
                scrollDownBtn.addEventListener('click', function() {
                    window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'smooth' });
                });
                window.addEventListener('scroll', syncScrollBtns, { passive: true });
                syncScrollBtns();
            }

            // Smooth scroll-reveal transitions for sections and cards
            var revealTargets = document.querySelectorAll(
                '.v3-welcome-sec .container-v3, ' +
                '.v3-cat-sec .v3-cat-header, ' +
                '.v3-cat-sec .v3-cat-card, ' +
                '.v3-afterpay-sec .container-v3, ' +
                '.v3-dyp-sec .container-v3, ' +
                '.v3-pro-club-sec .v3-pc-card, ' +
                '.v3-scrap-sec .container-v3, ' +
                '.v3-sm-pro-sec .container-v3, ' +
                '.v3-family-sec .container-v3, ' +
                '.v3-mural-sec .container-v3, ' +
                '.v3-reviews-sec .container-v3, ' +
                '.v3-info-sec .v3-info-item, ' +
                '.v3-footer .v3-footer-grid'
            );

            if (revealTargets.length) {
                if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    revealTargets.forEach(function(el) {
                        if (el.classList.contains('v3-cat-card')) {
                            var siblings = Array.prototype.slice.call(el.parentElement.children);
                            var idx = siblings.indexOf(el);
                            el.style.transitionDelay = ((idx % 4) * 70) + 'ms';
                        } else if (el.classList.contains('v3-pc-card')) {
                            var pcSiblings = Array.prototype.slice.call(el.parentElement.children);
                            el.style.transitionDelay = (pcSiblings.indexOf(el) * 90) + 'ms';
                        } else if (el.classList.contains('v3-info-item')) {
                            var infoSiblings = Array.prototype.slice.call(el.parentElement.children);
                            el.style.transitionDelay = ((infoSiblings.indexOf(el) % 3) * 70) + 'ms';
                        }
                        el.classList.add('v3-reveal');
                    });

                    var revealObserver = new IntersectionObserver(function(entries, observer) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('v3-in-view');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

                    revealTargets.forEach(function(el) {
                        revealObserver.observe(el);
                    });
                }
            }
        })();
    </script>
</body>

</html>