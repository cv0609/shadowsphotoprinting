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

        .container-v3-header,
        .container-v3 {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 clamp(24px, 5vw, 96px);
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
            justify-content: center;
            gap: 6px;
            list-style: none;
            margin: 0 auto;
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

        .v3-mob-icon,
        .v3-mob-chevron,
        .v3-mob-upload-icon {
            display: none;
        }

        /* My Account Dropdown */
        .v3-account-item {
            position: relative;
        }

        .v3-account-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            min-width: 232px;
            background: var(--white);
            border: 1px solid #DCE2DC;
            border-top: 3px solid var(--dusty-pink);
            border-radius: 0 0 12px 12px;
            box-shadow: 0 16px 34px rgba(48, 54, 50, 0.14);
            padding: 8px;
            z-index: 1065;
        }

        .v3-account-item:hover .v3-account-dropdown,
        .v3-account-item.open .v3-account-dropdown {
            display: block;
        }

        .v3-account-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            margin-bottom: 6px;
            background: var(--warm-ivory);
            border-radius: 8px;
            border-bottom: 1px solid #EAECE9;
        }

        .v3-account-user img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #E2E6E1;
        }

        .v3-account-user-name {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: var(--charcoal);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .v3-account-avatar-fallback {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--eucalyptus);
            color: var(--white);
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            text-transform: uppercase;
        }

        .v3-account-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .v3-account-menu li {
            margin-bottom: 2px;
        }

        .v3-account-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 10px;
            border-radius: 6px;
            font-family: 'DM Sans', 'Figtree', sans-serif;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--charcoal) !important;
            text-decoration: none;
        }

        .v3-account-menu a i {
            width: 16px;
            text-align: center;
            color: var(--eucalyptus);
            font-size: 13px;
        }

        .v3-account-menu li.v3-account-logout {
            margin-top: 6px;
            padding-top: 6px;
            border-top: 1px solid #EAECE9;
        }

        .v3-account-menu li.v3-account-logout a:hover {
            background-color: #FAF2F4;
            color: #87374D !important;
        }

        .v3-account-menu li.v3-account-logout a:hover i {
            color: #87374D;
        }

        .v3-account-menu a:hover {
            background-color: var(--pale-eucalyptus);
            color: var(--eucalyptus) !important;
        }

        @media (max-width: 1024px) {
            .v3-account-dropdown {
                position: static;
                box-shadow: none;
                border: 1px solid #EAECE9;
                border-top: 2px solid var(--dusty-pink);
                border-radius: 8px;
                margin-top: 4px;
                width: 100%;
            }

            .v3-account-item:hover .v3-account-dropdown {
                display: none;
            }

            .v3-account-item.open .v3-account-dropdown {
                display: block;
            }
        }

        .v3-header-actions {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-shrink: 0;
        }

        .v3-cart-icon-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            color: var(--charcoal) !important;
            font-size: 18px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .v3-cart-icon-link:hover {
            background-color: var(--pale-eucalyptus);
            color: var(--eucalyptus) !important;
        }

        .v3-cart-badge {
            position: absolute;
            top: -2px;
            right: -5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            background-color: var(--eucalyptus);
            color: var(--white);
            font-family: 'DM Sans', 'Figtree', sans-serif;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1;
            white-space: nowrap;
            box-sizing: border-box;
            border: 2px solid var(--white);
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
            justify-content: space-between;
            flex: 1;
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
            padding: 34px 0 0;
        }

        .v3-hero-eyebrow {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 10px;
        }

        .v3-hero-title {
            font-family: 'Marcellus', Georgia, serif;
            font-size: clamp(44px, 4vw, 64px);
            font-weight: 400;
            line-height: 1.08;
            margin: 0 0 16px;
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
            font-size: 17.5px;
            color: rgba(255, 255, 255, 0.9);
            max-width: 100%;
            margin-bottom: 22px;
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
            margin-top: 0;
            max-width: clamp(380px, 31vw, 480px);
            width: 100%;
            margin-left: auto;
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
            margin-top: 34px;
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
            font-size: clamp(44px, 3.3vw, 50px);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0;
            color: #292725;
            max-width: 620px;
            max-width: 100%;
            margin: 0 0 18px;
        }

        .v3-welcome-sub {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 18px;
            font-weight: 400;
            line-height: 1.6;
            letter-spacing: 0;
            color: #363B35;
            max-width: 600px;
            max-width: 100%;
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
            padding-bottom: 10px;
            border-bottom: 1px solid #E6E9E4;
            margin-bottom: 14px;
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
            .v3-welcome-sec {
                padding: 32px 0 28px;
            }

            .v3-cat-sec {
                padding: 0 0 38px;
            }

            .v3-cat-boundary {
                padding-top: 28px;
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
            font-size: clamp(44px, 3.3vw, 50px);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0;
            color: #292725;
            margin: 0 0 14px;
        }

        .v3-dyp-sub {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 18px;
            line-height: 1.55;
            color: #363B35;
            max-width: 580px;
            max-width: 100%;
            margin: 0 0 18px;
        }

        .v3-dyp-list {
            list-style: disc;
            padding-left: 20px;
            margin: 0 0 26px;
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 17.5px;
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
            max-width: 100%;
            width: 100%;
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

        .v3-scrap-img-wrap {
            overflow: hidden;
            border-radius: 6px;
            box-shadow: 0 10px 26px rgba(48, 54, 50, 0.08);
            transition: transform 0.28s ease, box-shadow 0.28s ease;
        }

        .v3-scrap-img-wrap:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 38px rgba(48, 54, 50, 0.14);
        }

        .v3-scrap-img {
            width: 100%;
            aspect-ratio: 558 / 418.5;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }

        .v3-scrap-img-wrap:hover .v3-scrap-img {
            transform: scale(1.03);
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
            max-width: 600px;
            max-width: 100%;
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
            font-size: 17.5px;
            line-height: 1.55;
            color: #55605A;
            max-width: 600px;
            max-width: 100%;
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
            font-size: 17.5px;
            font-weight: 400;
            line-height: 26px;
            color: #363B35;
            max-width: 600px;
            max-width: 100%;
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
            font-size: 17.5px;
            font-weight: 400;
            line-height: 27px;
            letter-spacing: 0;
            color: #363B35;
            max-width: 600px;
            max-width: 100%;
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
            border: 1px solid rgba(217, 203, 184, 0.65);
            border-radius: 18px;
            padding: 6px;
            width: 100%;
            max-width: 100%;
            box-shadow: 0 18px 40px rgba(48, 54, 50, 0.12);
            position: relative;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .v3-family-mat:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 46px rgba(48, 54, 50, 0.16);
        }

        .v3-family-img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            object-position: center center;
            border-radius: 14px;
            display: block;
            transition: transform 0.35s ease;
        }

        .v3-family-mat:hover .v3-family-img {
            transform: scale(1.02);
        }

        .v3-preview-pill {
            position: absolute;
            right: 16px;
            bottom: 16px;
            background: rgba(41, 39, 37, 0.78);
            color: var(--white);
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            backdrop-filter: blur(4px);
            transition: background-color 0.2s ease;
        }

        .v3-family-mat:hover .v3-preview-pill {
            background: var(--eucalyptus);
        }

        /* Lightbox Preview Modal */
        .v3-lightbox {
            position: fixed;
            inset: 0;
            z-index: 1200;
            background: rgba(20, 26, 22, 0.84);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        @keyframes v3LightboxPop {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(8px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .v3-lightbox.open {
            display: flex;
        }

        .v3-lightbox-dialog {
            position: relative;
            width: fit-content;
            max-width: min(92vw, 960px);
            background: var(--warm-ivory);
            border: 1px solid rgba(217, 203, 184, 0.85);
            border-radius: 18px;
            padding: 10px;
            box-shadow: 0 28px 64px rgba(0, 0, 0, 0.42);
            animation: v3LightboxPop 0.22s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .v3-lightbox-img {
            width: auto;
            max-width: 100%;
            max-height: 76vh;
            height: auto;
            border-radius: 12px;
            display: block;
            margin: 0 auto;
        }

        .v3-lightbox-caption {
            font-family: 'Figtree', 'DM Sans', sans-serif;
            font-size: 14.5px;
            font-weight: 500;
            color: var(--charcoal);
            text-align: center;
            padding: 11px 12px 4px;
            margin: 0;
        }

        .v3-lightbox-close {
            position: absolute;
            top: -14px;
            right: -14px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px solid var(--white);
            background: var(--eucalyptus);
            color: var(--white);
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
        }

        .v3-lightbox-close:hover {
            background: var(--deep-eucalyptus);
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

        .v3-mural-frame {
            position: relative;
            display: inline-block;
            width: 100%;
            max-width: 100%;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .v3-mural-frame:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 38px rgba(48, 54, 50, 0.14);
        }

        .v3-mural-frame:hover .v3-mural-img {
            transform: scale(1.02);
        }

        .v3-mural-frame:hover .v3-preview-pill {
            background: var(--eucalyptus);
        }

        .v3-mural-img {
            width: 100%;
            max-width: 100%;
            aspect-ratio: 558 / 256;
            object-fit: cover;
            display: block;
            border-radius: 12px;
            transition: transform 0.35s ease;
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

        .v3-dyp-sec>.container-v3::before,
        .v3-pro-club-sec>.container-v3::before,
        .v3-scrap-sec>.container-v3::before,
        .v3-sm-pro-sec>.container-v3::before,
        .v3-family-sec>.container-v3::before,
        .v3-mural-sec>.container-v3::before,
        .v3-reviews-sec>.container-v3::before,
        .v3-info-sec>.container-v3::before {
            content: "";
            display: block;
            height: 1px;
            background-color: #ECEAE4;
            margin-bottom: 50px;
        }

        @media (max-width: 767px) {

            .v3-dyp-sec>.container-v3::before,
            .v3-pro-club-sec>.container-v3::before,
            .v3-scrap-sec>.container-v3::before,
            .v3-sm-pro-sec>.container-v3::before,
            .v3-family-sec>.container-v3::before,
            .v3-mural-sec>.container-v3::before,
            .v3-reviews-sec>.container-v3::before,
            .v3-info-sec>.container-v3::before {
                margin-bottom: 28px;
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
            .v3-afterpay-sec {
                padding: 0 0 28px;
            }

            .v3-dyp-sec,
            .v3-pro-club-sec,
            .v3-scrap-sec,
            .v3-sm-pro-sec,
            .v3-family-sec,
            .v3-mural-sec,
            .v3-reviews-sec,
            .v3-info-sec {
                padding: 0 0 32px;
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

        .v3-hero .col-md-7:first-child {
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

            .v3-hero .col-md-7:first-child,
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
            .v3-header.v3-menu-open {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                width: 100%;
                z-index: 1060;
            }

            .container-v3-header,
            .container-v3 {
                padding: 0 24px;
            }

            .v3-header-inner {
                padding: 6px 0;
                position: static;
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
                max-width: 100%;
                max-height: calc(100dvh - var(--v3-header-bottom, 108px) - 8px);
                overflow: hidden;
                z-index: 1055;
                background: var(--white);
                border-top: 1px solid #EAECE9;
                border-bottom: 2px solid var(--eucalyptus);
                border-radius: 0 0 12px 12px;
                padding: 0;
                box-shadow: 0 18px 34px rgba(0, 0, 0, 0.14);
            }

            .v3-nav-wrap.open {
                display: flex;
                flex-direction: column;
                align-items: stretch;
            }

            .v3-nav {
                flex: 1 1 auto;
                width: 100%;
                min-height: 0;
                overflow-y: auto;
                overscroll-behavior: contain;
                -webkit-overflow-scrolling: touch;
                flex-direction: column;
                flex-wrap: nowrap;
                align-items: stretch;
                justify-content: flex-start;
                gap: 0;
                padding: 10px 20px 10px;
                margin: 0;
            }

            .v3-nav > li {
                width: 100%;
                border-bottom: 1px solid #EAECE9;
            }

            .v3-nav > li:last-child {
                border-bottom: none;
            }

            .v3-nav-link {
                width: 100%;
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 13px 4px;
                font-size: 15px;
                font-weight: 500;
                line-height: 1.35;
            }

            .v3-nav-link::after {
                display: none;
            }

            .v3-desk-caret {
                display: none !important;
            }

            .v3-mob-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 20px;
                height: 20px;
                flex-shrink: 0;
                color: var(--eucalyptus, #526F60);
            }

            .v3-mob-chevron {
                display: inline-flex;
                align-items: center;
                margin-left: auto;
                color: #6B746E;
                font-size: 13px;
            }

            .v3-header-actions {
                flex-shrink: 0;
                position: sticky;
                bottom: 0;
                background: var(--white);
                margin-top: 0;
                padding: 12px 20px 14px;
                border-top: 1px solid #EAECE9;
                width: 100%;
                gap: 14px;
                align-items: center;
            }

            .v3-cart-icon-link {
                padding-right: 14px;
                border-right: 1px solid #EAECE9;
            }

            .v3-mob-upload-icon {
                display: inline-flex;
                align-items: center;
                margin-right: 7px;
            }

            .v3-upload-btn {
                flex: 1;
                justify-content: center;
                padding: 10px 18px;
                border-radius: 8px;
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
    <div class="v3-promo-bar" style="cursor: pointer;" onclick="openAugustPromotion()">
        <a href="javascript:void(0);">New here? Get 10% off your first order</a>
    </div>

    <!-- Header & Navigation -->
    <header class="v3-header">
        <div class="container-v3-header">
            <div class="v3-header-inner">
                <a href="{{ url('/') }}" class="v3-logo-link">
                    <img src="{{ asset('assets/images/logo-shadows-v3.png') }}?v=3" alt="Shadows Affordable Memories - Community Art, History & Creative Gallery" class="v3-logo-brand-img">
                </a>

                <button type="button" class="v3-mobile-toggle" id="v3MobileToggle">
                    <i class="fa-solid fa-bars"></i> Menu
                </button>

                <div class="v3-nav-wrap" id="v3NavWrap">
                    <ul class="v3-nav">
                        <li>
                            <a href="{{ url('shop') }}" class="v3-nav-link">
                                <span class="v3-mob-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m21 15-4.5-4.5L7 20"/></svg></span>
                                <span>Photo Prints</span>
                                <span class="v3-mob-chevron" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('get-a-quote') }}" class="v3-nav-link">
                                <span class="v3-mob-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 9 4.5-9 4.5-9-4.5Z"/><path d="m3 12 9 4.5 9-4.5"/><path d="m3 16.5 9 4.5 9-4.5"/></svg></span>
                                <span>Bulk Quotes</span>
                            </a>
                        </li>
                        <li>
                            <a href="#camera-clubs" class="v3-nav-link">
                                <span class="v3-mob-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                                <span>Camera Clubs</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('shop') }}" class="v3-nav-link">
                                <span class="v3-mob-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 6s1.5-2 5-2 5 2 5 2v14s-1.5-1-5-1-5 1-5 1V6Z"/><path d="M12 6s1.5-2 5-2 5 2 5 2v14s-1.5-1-5-1-5 1-5 1V6Z"/></svg></span>
                                <span>Scrapbook Printing</span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="v3-nav-link" id="v3MenuToggle">
                                <span class="v3-mob-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span>
                                <span>Menu</span>
                                <i class="fa-solid fa-caret-down v3-desk-caret" style="font-size: 11px;"></i>
                                <span class="v3-mob-chevron" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                            </a>
                        </li>
                        @auth
                        <li class="v3-account-item" id="v3AccountItem">
                            <a href="javascript:void(0);" class="v3-nav-link" id="v3AccountToggle">
                                <span class="v3-mob-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                                <span>My Account</span>
                                <i class="fa-solid fa-caret-down v3-desk-caret" style="font-size: 11px;"></i>
                                <span class="v3-mob-chevron" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                            </a>
                            <div class="v3-account-dropdown">
                                <div class="v3-account-user">
                                    @php
                                    $v3User = Auth::user();
                                    $v3UserName = trim((string) ($v3User->username ?? $v3User->name ?? $v3User->email ?? 'U'));
                                    $v3UserInitial = strtoupper(substr($v3UserName !== '' ? $v3UserName : 'U', 0, 1));
                                    $v3UserImg = (!empty($v3User->image) && file_exists(public_path($v3User->image))) ? asset($v3User->image) : null;
                                    @endphp
                                    @if($v3UserImg)
                                    <img src="{{ $v3UserImg }}" alt="{{ $v3UserName }}" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline-flex';">
                                    <span class="v3-account-avatar-fallback" style="display: none;">{{ $v3UserInitial }}</span>
                                    @else
                                    <span class="v3-account-avatar-fallback">{{ $v3UserInitial }}</span>
                                    @endif
                                    <span class="v3-account-user-name">{{ $v3UserName }}</span>
                                </div>
                                <ul class="v3-account-menu">
                                    <li><a href="{{ route('dashboard') }}"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                                    @if(Auth::user()->role == 'affiliate')
                                    <li><a href="{{ route('ambassador') }}"><i class="fa-solid fa-users"></i> Ambassador</a></li>
                                    <li><a href="{{ route('ambassador.blog') }}"><i class="fa-solid fa-pen-to-square"></i> Blog</a></li>
                                    @endif
                                    <li><a href="{{ route('orders') }}"><i class="fa-solid fa-bag-shopping"></i> Orders</a></li>
                                    <li><a href="{{ route('address') }}"><i class="fa-solid fa-house"></i> Addresses</a></li>
                                    <li><a href="{{ route('account-details') }}"><i class="fa-solid fa-user"></i> Account details</a></li>
                                    <li class="v3-account-logout"><a href="{{ route('user-logout') }}"><i class="fa-solid fa-arrow-right-from-bracket"></i> Log out</a></li>
                                </ul>
                            </div>
                        </li>
                        @else
                        <li>
                            <a href="javascript:void(0);" class="v3-nav-link" data-bs-toggle="modal" data-bs-target="#login-form">
                                <span class="v3-mob-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                                <span>Login</span>
                            </a>
                        </li>
                        @endauth
                    </ul>

                    @php
                    $v3CartCount = \App\Models\Cart::getCartCount();
                    @endphp
                    <div class="v3-header-actions">
                        <a href="{{ route('cart') }}" class="v3-cart-icon-link" aria-label="View shopping cart" title="Shopping Cart">
                            <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                            <span class="kt-cart-total v3-cart-badge">{{ $v3CartCount > 99 ? '99+' : $v3CartCount }}</span>
                        </a>

                        <a href="{{ route('design-your-prints') }}" class="v3-upload-btn">
                            <span class="v3-mob-upload-icon" aria-hidden="true"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14.9A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.24"/><path d="M12 12v9"/><path d="m16 16-4-4-4 4"/></svg></span>
                            Upload &amp; Order
                        </a>
                    </div>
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
                                <li><a href="{{ url('our-products/canvas-prints') }}">Canvas Prints</a></li>
                                <li><a href="{{ url('our-products/photo-enlargements') }}">Photo Enlargements</a></li>
                                <li><a href="{{ url('our-products/poster-prints') }}">Poster Prints</a></li>
                                <li><a href="{{ url('our-products/print-bundles-for-every-occasion') }}">Print Bundles</a></li>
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
                                <li><a href="{{ url('/#photographers') }}">Professional Photographers</a></li>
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
            <div class="row align-items-center g-5 v3-hero-row">
                <div class="col-md-7">
                    <div class="v3-hero-eyebrow">GLENREAGH / NSW</div>

                    <h1 class="v3-hero-title">
                        <span class="line-white">Professional Prints.</span>
                        <span class="line-pink">Surprisingly Low Prices.</span>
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

                <div class="col-md-5">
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
                    <div class="v3-scrap-img-wrap">
                        <img src="{{ asset('assets/images/scrapbook-prints-v3.jpg') }}?v=2" alt="Digital Scrapbook Printing" class="v3-scrap-img" loading="lazy">
                    </div>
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
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="v3-family-eyebrow">THE PEOPLE BEHIND THE PRINTS</div>
                    <h2 class="v3-family-title">Meet the Shadows Family</h2>
                    <p class="v3-family-text">
                        We&rsquo;re a family of photographers running a print lab in the little country town of Glenreagh, NSW.
                    </p>
                    <p class="v3-family-text">
                        We&rsquo;re passionate about supporting photographers, camera clubs and digital scrapbookers throughout Australia and New Zealand, providing quality printing at affordable prices.
                    </p>
                    <p class="v3-family-text">
                        We respect your creative work and do not make any changes to your images. Every image is individually checked, printed in-house and inspected before packing.
                    </p>
                    <p class="v3-family-text">
                        Our name comes from Shadow, our much-loved Staffy. If you visit us in Boundary Street, look for her in the mural.
                    </p>
                    <p class="v3-family-text mb-0">
                        And now, of course, there&rsquo;s Joblin, our Australian Bulldog, who seems to think she&rsquo;s running the business!
                    </p>
                    <a href="{{ url('more-info') }}" class="v3-family-btn">Learn more</a>
                </div>
                <div class="col-lg-6">
                    <div class="v3-family-mat">
                        <img src="{{ asset('assets/images/meet-family-shadows-v3.jpg') }}" alt="Terri, Alysha and Joblin at Shadows Affordable Memories" class="v3-family-img" loading="lazy">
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
                    <div class="v3-mural-frame">
                        <img src="{{ asset('assets/images/shadow-client-img.png') }}" alt="Shadows Affordable Memories Community Mural in Glenreagh" class="v3-mural-img" loading="lazy">
                    </div>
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
                    <a href="{{ url('/') }}" class="v3-footer-logo-wrap">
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

    <!-- Image Lightbox Preview Modal -->
    <div class="v3-lightbox" id="v3ImageLightbox" role="dialog" aria-modal="true" aria-label="Image preview">
        <div class="v3-lightbox-dialog">
            <button type="button" class="v3-lightbox-close" id="v3LightboxClose" aria-label="Close preview">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
            <img src="" alt="Preview" class="v3-lightbox-img" id="v3LightboxImg">
            <p class="v3-lightbox-caption" id="v3LightboxCaption"></p>
        </div>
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

            function updateToggleIcon(anyOpen) {
                if (!mobileToggle) return;
                if (anyOpen && window.innerWidth <= 1024) {
                    mobileToggle.innerHTML = '<i class="fa-solid fa-xmark" aria-hidden="true"></i>';
                    mobileToggle.setAttribute('aria-expanded', 'true');
                    mobileToggle.setAttribute('aria-label', 'Close menu');
                } else {
                    mobileToggle.innerHTML = '<i class="fa-solid fa-bars" aria-hidden="true"></i> Menu';
                    mobileToggle.setAttribute('aria-expanded', 'false');
                    mobileToggle.setAttribute('aria-label', 'Open menu');
                }
            }

            function syncOverlay() {
                var anyOpen = (navWrap && navWrap.classList.contains('open')) ||
                    (megaMenu && megaMenu.classList.contains('open'));
                updateToggleIcon(anyOpen);
                if (header) {
                    header.classList.toggle('v3-menu-open', window.innerWidth <= 1024 && anyOpen);
                }
                if (!overlay) return;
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
                if (header) header.classList.remove('v3-menu-open');
                updateToggleIcon(false);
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
                    var isCurrentlyOpen = navWrap.classList.contains('open') ||
                        (megaMenu && megaMenu.classList.contains('open'));
                    if (isCurrentlyOpen) {
                        closeAllMenus();
                    } else {
                        if (megaMenu) megaMenu.classList.remove('open');
                        navWrap.classList.add('open');
                        syncOverlay();
                    }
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

            var accountItem = document.getElementById('v3AccountItem');
            var accountToggle = document.getElementById('v3AccountToggle');
            if (accountItem && accountToggle) {
                accountToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    accountItem.classList.toggle('open');
                });
                accountItem.addEventListener('mouseleave', function() {
                    if (window.innerWidth > 1024) {
                        accountItem.classList.remove('open');
                    }
                });
                document.addEventListener('click', function(e) {
                    if (!accountItem.contains(e.target)) {
                        accountItem.classList.remove('open');
                    }
                });
            }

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
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
                scrollDownBtn.addEventListener('click', function() {
                    window.scrollTo({
                        top: document.documentElement.scrollHeight,
                        behavior: 'smooth'
                    });
                });
                window.addEventListener('scroll', syncScrollBtns, {
                    passive: true
                });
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
                    }, {
                        threshold: 0.12,
                        rootMargin: '0px 0px -30px 0px'
                    });

                    revealTargets.forEach(function(el) {
                        revealObserver.observe(el);
                    });
                }
            }

            // Image Lightbox Preview
            var lightbox = document.getElementById('v3ImageLightbox');
            var lightboxImg = document.getElementById('v3LightboxImg');
            var lightboxCaption = document.getElementById('v3LightboxCaption');
            var lightboxClose = document.getElementById('v3LightboxClose');
            var previewTriggers = document.querySelectorAll('[data-v3-preview-src]');

            if (lightbox && lightboxImg && previewTriggers.length) {
                var openLightbox = function(src, caption) {
                    lightboxImg.src = src;
                    if (lightboxCaption) {
                        lightboxCaption.textContent = caption || '';
                    }
                    lightbox.classList.add('open');
                };

                var closeLightbox = function() {
                    lightbox.classList.remove('open');
                    lightboxImg.src = '';
                };

                previewTriggers.forEach(function(trigger) {
                    trigger.addEventListener('click', function() {
                        openLightbox(this.getAttribute('data-v3-preview-src'), this.getAttribute('data-v3-preview-caption'));
                    });
                    trigger.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            openLightbox(this.getAttribute('data-v3-preview-src'), this.getAttribute('data-v3-preview-caption'));
                        }
                    });
                });

                if (lightboxClose) {
                    lightboxClose.addEventListener('click', closeLightbox);
                }

                lightbox.addEventListener('click', function(e) {
                    if (e.target === lightbox) {
                        closeLightbox();
                    }
                });

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && lightbox.classList.contains('open')) {
                        closeLightbox();
                    }
                });
            }
        })();
    </script>

    <style>
        #login-form .modal-dialog {
            max-width: 820px !important;
            width: 94% !important;
            margin: 1rem auto !important;
        }

        #login-form .modal-content {
            border-radius: 16px !important;
            border: 1px solid #E4DEC9 !important;
            box-shadow: 0 24px 60px rgba(20, 26, 22, 0.32) !important;
            padding: 0 !important;
            background: #FAF7F0 !important;
            color: #303632 !important;
            font-family: 'Figtree', 'DM Sans', sans-serif !important;
            overflow: hidden !important;
        }

        #login-form .modal-header {
            border-bottom: 3px solid #E1B1BA !important;
            padding: 14px 22px !important;
            background: #506B5B !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            position: relative;
            z-index: 10;
        }

        #login-form .v3-login-modal-title {
            margin: 0 !important;
            font-family: 'Marcellus', Georgia, serif !important;
            font-size: 20px !important;
            font-weight: 400 !important;
            color: #FFFFFF !important;
            letter-spacing: 0.01em;
        }

        #login-form .btn-close {
            width: 32px !important;
            height: 32px !important;
            padding: 0 !important;
            margin: 0 !important;
            border-radius: 50% !important;
            background-color: rgba(255, 255, 255, 0.16) !important;
            filter: invert(1) grayscale(100%) brightness(200%) !important;
            opacity: 0.92 !important;
            cursor: pointer;
            position: relative;
            z-index: 11;
            transition: background-color 0.2s ease, opacity 0.2s ease;
        }

        #login-form .btn-close:hover {
            background-color: rgba(255, 255, 255, 0.28) !important;
            opacity: 1 !important;
        }

        #login-form .woocommerce-notices-wrapper {
            padding: 24px 26px 26px !important;
            background: #FAF7F0 !important;
        }

        #login-form .customer_login {
            background: #FFFFFF !important;
            border: 1px solid #E4DEC9 !important;
            border-radius: 12px !important;
            padding: 22px 24px !important;
            height: 100% !important;
            box-shadow: 0 4px 14px rgba(48, 54, 50, 0.04) !important;
        }

        #login-form .customer_login h2 {
            font-family: 'Marcellus', Georgia, serif !important;
            font-size: 25px !important;
            font-weight: 400 !important;
            color: #292725 !important;
            margin: 0 0 16px !important;
            padding-bottom: 10px !important;
            border-bottom: 1px solid #F0EBE0 !important;
        }

        #login-form .woocommerce-wrapper {
            margin-bottom: 14px !important;
        }

        #login-form .woocommerce-wrapper label {
            display: block !important;
            font-family: 'Figtree', 'DM Sans', sans-serif !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: #303632 !important;
            margin-bottom: 6px !important;
        }

        #login-form .woocommerce-wrapper input[type="text"],
        #login-form .woocommerce-wrapper input[type="email"],
        #login-form .woocommerce-wrapper input[type="password"] {
            width: 100% !important;
            padding: 10px 12px !important;
            border: 1px solid #C8D2CB !important;
            border-radius: 8px !important;
            font-size: 14.5px !important;
            color: #303632 !important;
            background: #FFFFFF !important;
            box-shadow: none !important;
            transition: border-color 0.2s ease !important;
        }

        #login-form .woocommerce-wrapper input[type="text"]:focus,
        #login-form .woocommerce-wrapper input[type="email"]:focus,
        #login-form .woocommerce-wrapper input[type="password"]:focus {
            outline: none !important;
            border-color: #506B5B !important;
        }

        #login-form .woocommerce-wrapper input[type="checkbox"] {
            accent-color: #506B5B !important;
            width: auto !important;
            margin-right: 6px !important;
            vertical-align: middle !important;
        }

        #login-form .woocommerce-wrapper span {
            color: #4F5852 !important;
            font-size: 13.5px !important;
        }

        #login-form .v3-remember-row {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
        }

        #login-form .v3-remember-row input[type="checkbox"] {
            width: 16px !important;
            height: 16px !important;
            margin: 0 !important;
            flex-shrink: 0 !important;
        }

        #login-form .v3-remember-row label,
        #login-form .v3-remember-row span {
            display: inline-block !important;
            width: auto !important;
            margin: 0 !important;
            font-weight: 400 !important;
            color: #4F5852 !important;
            font-size: 13.5px !important;
            line-height: 1.3 !important;
        }

        #login-form .login-btn {
            width: 100% !important;
            background-color: #526F60 !important;
            color: #FFFFFF !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 11px 24px !important;
            font-size: 14.5px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            transition: background-color 0.2s ease !important;
        }

        #login-form .login-btn:hover {
            background-color: #354D40 !important;
        }

        #login-form .lost_password {
            margin: 6px 0 0 !important;
        }

        #login-form .lost_password a {
            color: #506B5B !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            text-decoration: none !important;
        }

        #login-form .lost_password a:hover {
            color: #87374D !important;
            text-decoration: underline !important;
        }

        @media (max-width: 991px) {
            #login-form .row {
                row-gap: 16px;
            }
            #login-form .woocommerce-notices-wrapper {
                padding: 18px 16px 20px !important;
            }
            #login-form .customer_login {
                padding: 18px 18px !important;
            }
        }
    </style>

    <!-- Login / Register Modal -->
    <div class="login-popup">
        <div class="modal fade" id="login-form" tabindex="-1" aria-hidden="true" style="z-index: 9999999 !important;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="v3-login-modal-title">Welcome to Shadows</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="woocommerce-notices-wrapper">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="customer_login">
                                    <div class="woocommerce-form">
                                        <h2>Login</h2>
                                        <span class="text-success fw-semibold d-block mb-2" id="login-success"></span>
                                        <span class="text-danger d-block mb-2" id="login-error"></span>
                                        <form action="#" method="post" class="input-color">
                                            <div class="woocommerce-wrapper">
                                                <label for="login-name">Username or email address *</label>
                                                <input type="text" name="name" id="login-name" placeholder="Enter username or email">
                                                <span class="text-danger d-none error" id="login-name-error"></span>
                                            </div>
                                            <div class="woocommerce-wrapper">
                                                <label for="login-password">Password *</label>
                                                <input type="password" name="password" id="login-password" placeholder="Enter password">
                                                <span class="text-danger d-none error" id="login-email-error"></span>
                                            </div>
                                            <div class="woocommerce-wrapper">
                                                <button type="button" id="login" class="login-btn">Login</button>
                                            </div>
                                            <div class="woocommerce-wrapper v3-remember-row">
                                                <input type="checkbox" id="v3RememberMe">
                                                <label for="v3RememberMe">Remember me</label>
                                            </div>
                                            <p class="woocommerce-LostPassword lost_password mb-0">
                                                <a href="{{ route('forgot-password') }}">Lost your password?</a>
                                            </p>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="customer_login">
                                    <div class="woocommerce-form">
                                        <h2>Register</h2>
                                        <span class="text-success d-block mb-2" id="register-success"></span>
                                        <form action="" method="post" class="input-color">
                                            @csrf
                                            <div class="woocommerce-wrapper">
                                                <label for="register-name">Username *</label>
                                                <input type="text" name="name" id="register-name" placeholder="Enter username">
                                                <span class="text-danger d-none error" id="register-name-error"></span>
                                            </div>
                                            <div class="woocommerce-wrapper">
                                                <label for="register-email">Email address *</label>
                                                <input type="text" name="email" id="register-email" placeholder="Enter email address">
                                                <span class="text-danger d-none error" id="register-email-error"></span>
                                            </div>
                                            <div class="woocommerce-wrapper">
                                                <label for="register-password">Password *</label>
                                                <input type="password" name="password" id="register-password" placeholder="Enter password">
                                                <span class="text-danger d-none error" id="register-password-error"></span>
                                            </div>
                                            <div class="woocommerce-wrapper mb-0">
                                                <button type="button" id="user-register" class="login-btn">Register</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        (function() {
            $('#login-form .btn-close').on('click', function(e) {
                e.preventDefault();
                var el = document.getElementById('login-form');
                try {
                    if (window.bootstrap && bootstrap.Modal) {
                        var inst = (bootstrap.Modal.getInstance && bootstrap.Modal.getInstance(el)) ||
                            (bootstrap.Modal.getOrCreateInstance && bootstrap.Modal.getOrCreateInstance(el)) ||
                            new bootstrap.Modal(el);
                        inst.hide();
                    }
                    if (typeof $ !== 'undefined' && $(el).modal) {
                        $(el).modal('hide');
                    }
                } catch (err) {}
                setTimeout(function() {
                    if (el && el.classList.contains('show')) {
                        el.classList.remove('show');
                        el.style.display = 'none';
                        el.setAttribute('aria-hidden', 'true');
                        document.body.classList.remove('modal-open');
                        document.body.style.overflow = '';
                        document.body.style.paddingRight = '';
                        document.querySelectorAll('.modal-backdrop').forEach(function(b) {
                            b.remove();
                        });
                    }
                }, 50);
            });

            function validateEmail(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            }

            $("#user-register").on('click', function() {
                $(".error").addClass('d-none').html('');
                if (!$("#register-name").val()) {
                    $("#register-name-error").removeClass('d-none').html('This field is required.');
                } else if (!$("#register-email").val()) {
                    $("#register-email-error").removeClass('d-none').html('This field is required.');
                } else if (!validateEmail($("#register-email").val())) {
                    $("#register-email-error").removeClass('d-none').html('Please enter valid email.');
                } else if (!$("#register-password").val()) {
                    $("#register-password-error").removeClass('d-none').html('This field is required.');
                } else {
                    $.post("{{ route('user-register') }}", {
                            name: $("#register-name").val(),
                            email: $("#register-email").val(),
                            password: $("#register-password").val(),
                            '_token': '{{ csrf_token() }}'
                        })
                        .done(function(res) {
                            if (res.status === 'success') {
                                $('#register-success').html('Registration successful. A verification email has been sent.');
                            }
                        })
                        .fail(function(xhr) {
                            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.email) {
                                $("#register-email-error").removeClass('d-none').html(xhr.responseJSON.errors.email[0]);
                            }
                        });
                }
            });

            $("#login").on('click', function() {
                $(".error").addClass('d-none').html('');
                $("#login-error").html('');
                $("#login-success").html('');
                if (!$("#login-name").val()) {
                    $("#login-name-error").removeClass('d-none').html('This field is required.');
                } else if (!$("#login-password").val()) {
                    $("#login-email-error").removeClass('d-none').html('This field is required.');
                } else {
                    var $btn = $(this);
                    $btn.prop('disabled', true).text('Logging in...');
                    $.post("{{ route('user-login') }}", {
                            email: $("#login-name").val(),
                            password: $("#login-password").val(),
                            '_token': '{{ csrf_token() }}'
                        })
                        .done(function(res) {
                            if (res.status === 'success') {
                                $("#login-success").html('<i class="fa-solid fa-circle-check me-1"></i> Login successful! Welcome back.');
                                $btn.text('Logged in');
                                setTimeout(function() {
                                    window.location.reload();
                                }, 800);
                            } else {
                                $btn.prop('disabled', false).text('Login');
                            }
                        })
                        .fail(function(xhr) {
                            $btn.prop('disabled', false).text('Login');
                            if (xhr.status == 422) {
                                $("#login-error").removeClass('d-none').html('Invalid email or password');
                            }
                            if (xhr.status == 403) {
                                $("#login-error").removeClass('d-none').html('Please verify your email address before logging in');
                            }
                        });
                }
            });

            $(document).on('submit', '#augustPromotionForm', function(e) {
                e.preventDefault();
                var email = $('#promotionEmail').val();
                var submitBtn = $(this).find('button[type="submit"]');
                var originalText = submitBtn.html();
                submitBtn.html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Sending...').prop('disabled', true);

                $.ajax({
                    url: '{{ route("august.promotion.email") }}',
                    method: 'POST',
                    data: {
                        email: email,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(response) {
                        submitBtn.html(originalText).prop('disabled', false);
                        if (response.success) {
                            $('#successMessage').show();
                            $('#errorMessage').hide();
                            setTimeout(function() {
                                var el = document.getElementById('augustPromotionPopup');
                                if (el && window.bootstrap && bootstrap.Modal) {
                                    var inst = bootstrap.Modal.getInstance && bootstrap.Modal.getInstance(el);
                                    if (inst) inst.hide();
                                } else if (typeof $ !== 'undefined' && $(el).modal) {
                                    $(el).modal('hide');
                                }
                            }, 3000);
                        } else {
                            $('#errorText').text(response.message || 'An error occurred');
                            $('#errorMessage').show();
                            $('#successMessage').hide();
                        }
                    },
                    error: function(xhr) {
                        submitBtn.html(originalText).prop('disabled', false);
                        var message = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'An error occurred. Please try again.';
                        $('#errorText').text(message);
                        $('#errorMessage').show();
                        $('#successMessage').hide();
                    }
                });
            });
        })();

        function showV3Notice(title, message, actionLabel, onAction) {
            var modalEl = document.getElementById('v3NoticeModal');
            if (!modalEl) return;
            document.getElementById('v3NoticeTitle').textContent = title || 'Notice';
            document.getElementById('v3NoticeMessage').textContent = message || '';
            var actionBtn = document.getElementById('v3NoticeActionBtn');
            if (actionBtn) {
                actionBtn.textContent = actionLabel || 'OK';
                actionBtn.onclick = function() {
                    if (window.bootstrap && bootstrap.Modal) {
                        var inst = bootstrap.Modal.getInstance && bootstrap.Modal.getInstance(modalEl);
                        if (inst) inst.hide();
                    } else if (typeof $ !== 'undefined' && $(modalEl).modal) {
                        $(modalEl).modal('hide');
                    }
                    if (typeof onAction === 'function') {
                        setTimeout(onAction, 180);
                    }
                };
            }
            if (window.bootstrap && bootstrap.Modal) {
                var inst = (bootstrap.Modal.getInstance && bootstrap.Modal.getInstance(modalEl)) || new bootstrap.Modal(modalEl);
                inst.show();
            } else if (typeof $ !== 'undefined' && $(modalEl).modal) {
                $(modalEl).modal('show');
            }
        }

        function openAugustPromotion() {
            @auth
            var el = document.getElementById('augustPromotionPopup');
            var isClaimed = el && el.getAttribute('data-coupon-claimed') === '1';
            if (!isClaimed) {
                if (el) {
                    if (window.bootstrap && bootstrap.Modal) {
                        var inst = (bootstrap.Modal.getInstance && bootstrap.Modal.getInstance(el)) || new bootstrap.Modal(el);
                        inst.show();
                    } else if (typeof $ !== 'undefined' && $(el).modal) {
                        $(el).modal('show');
                    }
                }
            } else {
                const now = new Date();
                const month = now.toLocaleString('default', {
                    month: 'long'
                });
                showV3Notice('Promotion Already Claimed', `You have already received your ${month} promotion coupon!`, 'OK');
            }
            @else
            showV3Notice('10% Off Your First Order', 'Please Login or Sign Up to receive your 10% discount coupon!', 'Login / Sign Up', function() {
                var loginEl = document.getElementById('login-form');
                if (loginEl) {
                    if (window.bootstrap && bootstrap.Modal) {
                        var lInst = (bootstrap.Modal.getInstance && bootstrap.Modal.getInstance(loginEl)) || new bootstrap.Modal(loginEl);
                        lInst.show();
                    } else if (typeof $ !== 'undefined' && $(loginEl).modal) {
                        $(loginEl).modal('show');
                    }
                }
            });
            @endauth
        }
    </script>

    <!-- Custom V3 Notice Popup -->
    <div id="v3NoticeModal" class="modal fade" tabindex="-1" aria-hidden="true" style="z-index: 9999999 !important;">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content" style="border-radius: 16px; border: 1px solid #E2E6E1; overflow: hidden; box-shadow: 0 24px 54px rgba(48, 54, 50, 0.24);">
                <div class="modal-header" style="background: var(--eucalyptus); color: #FFFFFF; border-bottom: 3px solid var(--dusty-pink); min-height: 58px; padding: 12px 20px;">
                    <h5 class="modal-title mb-0" id="v3NoticeTitle" style="font-family: 'Marcellus', Georgia, serif; font-size: 19px; color: #FFFFFF;">Notice</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center" style="padding: 20px 24px 22px; background: #FFFFFF;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--warm-ivory); border: 1px solid #E2E6E1; color: var(--eucalyptus); display: inline-flex; align-items: center; justify-content: center; font-size: 17px; margin-bottom: 12px;">
                        <i class="fa-solid fa-gift" aria-hidden="true"></i>
                    </div>
                    <p id="v3NoticeMessage" style="font-family: 'Figtree', 'DM Sans', sans-serif; font-size: 16px; line-height: 1.6; color: var(--charcoal); margin: 0 0 18px;"></p>
                    <button type="button" id="v3NoticeActionBtn" class="btn" style="background: var(--eucalyptus); color: #FFFFFF; border: none; border-radius: 6px; padding: 8px 24px; min-width: 96px; font-size: 14px; font-weight: 600;">OK</button>
                </div>
            </div>
        </div>
    </div>

    @auth
    @if(auth()->user()->is_august_coupon != 1)
    <div id="augustPromotionPopup" class="modal fade" tabindex="-1" aria-hidden="true" data-coupon-claimed="{{ auth()->check() && auth()->user()->is_august_coupon == 1 ? '1' : '0' }}" style="z-index: 9999999 !important;">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 900px;">
            <div class="modal-content" style="border-radius: 16px; border: 1px solid #E2E6E1; overflow: hidden; box-shadow: 0 24px 54px rgba(48, 54, 50, 0.24);">
                <div class="modal-header" style="background: var(--eucalyptus); color: #FFFFFF; border-bottom: 3px solid var(--dusty-pink); padding: 14px 22px;">
                    <h5 class="modal-title mb-0" style="font-family: 'Marcellus', Georgia, serif; font-size: 20px; color: #FFFFFF;">
                        <i class="fa-solid fa-gift me-2" style="color: var(--dusty-pink);"></i>{{ date('M Y') }} Special Promotion
                    </h5>
                    <button type="button" class="btn-close btn-close-white close-august-popup" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 0; background: #FFFFFF;">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-md-6 d-flex align-items-center justify-content-center" style="background: var(--warm-ivory); padding: 12px; border-right: 1px solid #ECEAE4;">
                            <img src="{{ asset('august-new-order.jpg') }}" alt="Special Promotion" style="width: 100%; max-height: min(465px, 68vh); object-fit: contain; border-radius: 10px; box-shadow: 0 8px 20px rgba(48, 54, 50, 0.12);">
                        </div>
                        <div class="col-md-6 d-flex flex-column justify-content-center" style="padding: 26px 28px;">
                            <span style="display: inline-block; align-self: flex-start; background: #FAF2F4; color: #87374D; font-size: 11.5px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 4px 10px; border-radius: 999px; margin-bottom: 10px;">
                                10% OFF First Order
                            </span>
                            <h4 style="font-family: 'Marcellus', Georgia, serif; color: #292725; margin: 0 0 8px; font-size: 23px; line-height: 1.2;">Welcome to Shadows!</h4>
                            <p style="color: #55605A; margin-bottom: 16px; font-size: 14px; line-height: 1.55;">
                                Enter your email address below and we'll send your exclusive 10% discount coupon code instantly.
                            </p>
                            <form id="augustPromotionForm">
                                <div class="form-group mb-3">
                                    <input type="email" class="form-control" id="promotionEmail" placeholder="Enter your email address" required style="padding: 10px 12px; border-radius: 6px; border: 1px solid #D3D8D3; font-size: 14px; color: #303632;">
                                </div>
                                <button type="submit" class="btn w-100" style="background: var(--eucalyptus); border: none; padding: 11px 20px; border-radius: 6px; font-weight: 600; color: #FFFFFF; font-size: 14px;">
                                    <i class="fa-solid fa-paper-plane me-1"></i> Send Me My Coupon
                                </button>
                            </form>
                            <div id="successMessage" style="display: none; background: #E3EAE4; color: #1F4A37; padding: 10px 12px; border-radius: 6px; margin-top: 14px; font-size: 13.5px;">
                                <i class="fa-solid fa-circle-check me-1"></i>
                                <strong>Success!</strong> Your coupon code has been sent to your email.
                            </div>
                            <div id="errorMessage" style="display: none; background: #FAF2F4; color: #87374D; padding: 10px 12px; border-radius: 6px; margin-top: 14px; font-size: 13.5px;">
                                <i class="fa-solid fa-circle-exclamation me-1"></i>
                                <strong>Error!</strong> <span id="errorText"></span>
                            </div>
                            <p class="mb-0 mt-3" style="color: #7A827C; font-size: 12px;">
                                <i class="fa-solid fa-circle-info me-1"></i> Valid for first-time customers only.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endauth
</body>

</html>