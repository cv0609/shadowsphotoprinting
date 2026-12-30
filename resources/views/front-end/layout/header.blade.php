@php
$cartModel = app(App\Models\Cart::class);
$CartCount = $cartModel::getCartCount();
@endphp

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

    html,
    body,
    .main-page {
        overflow-x: clip !important;
    }

    .container-v3-header {
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
        padding: 0 clamp(24px, 5vw, 96px);
    }

    .v3-promo-bar {
        background-color: #FAF2F4;
        border-bottom: 1px solid rgba(225, 177, 186, 0.35);
        text-align: center;
        padding: 7px 16px;
        font-family: 'DM Sans', 'Figtree', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: var(--charcoal);
        line-height: 1.4;
    }

    .v3-promo-bar a {
        color: var(--charcoal) !important;
        text-decoration: none;
        border-bottom: 1px solid var(--dusty-pink);
        padding-bottom: 1px;
        transition: color 0.2s ease, border-color 0.2s ease;
    }

    .v3-promo-bar a:hover {
        color: var(--eucalyptus) !important;
        border-bottom-color: var(--eucalyptus);
    }

    .v3-header {
        background-color: var(--white);
        border-bottom: 1px solid #EAECE9;
        box-shadow: 0 2px 10px rgba(48, 54, 50, 0.05);
        position: sticky;
        top: 0;
        z-index: 1030;
        font-family: 'DM Sans', 'Figtree', sans-serif;
    }

    .v3-header a {
        text-decoration: none;
        transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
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
        height: auto;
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
        gap: 5px;
        padding: 7px 11px;
        border-radius: 6px;
        font-family: 'DM Sans', 'Figtree', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: var(--charcoal) !important;
        position: relative;
        white-space: nowrap;
        line-height: 1.4;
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
        color: var(--eucalyptus) !important;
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
        background: var(--white, #FFFFFF);
        border: 1px solid #DCE2DC;
        border-top: 3px solid var(--dusty-pink, #E1B1BA);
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
        background: var(--warm-ivory, #FAF7F0);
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
        color: var(--charcoal, #303632);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .v3-account-avatar-fallback {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: var(--eucalyptus, #506B5B);
        color: var(--white, #FFFFFF);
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
        color: var(--charcoal, #303632) !important;
        text-decoration: none;
    }

    .v3-account-menu a i {
        width: 16px;
        text-align: center;
        color: var(--eucalyptus, #506B5B);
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
        background-color: var(--pale-eucalyptus, #E3EAE4);
        color: var(--eucalyptus, #506B5B) !important;
    }

    @media (max-width: 1024px) {
        .v3-account-dropdown {
            position: static;
            box-shadow: none;
            border: 1px solid #EAECE9;
            border-top: 2px solid var(--dusty-pink, #E1B1BA);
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
        color: var(--charcoal, #303632) !important;
        font-size: 18px;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .v3-cart-icon-link:hover {
        background-color: var(--pale-eucalyptus, #E3EAE4);
        color: var(--eucalyptus, #506B5B) !important;
    }

    .v3-header .v3-cart-badge,
    .v3-header span.kt-cart-total.v3-cart-badge {
        position: absolute !important;
        top: -2px !important;
        right: -5px !important;
        transform: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: auto !important;
        min-width: 20px !important;
        height: 20px !important;
        padding: 0 6px !important;
        border-radius: 999px !important;
        background-color: var(--eucalyptus, #506B5B) !important;
        color: var(--white, #FFFFFF) !important;
        font-family: 'DM Sans', 'Figtree', sans-serif !important;
        font-size: 10.5px !important;
        font-weight: 700 !important;
        letter-spacing: -0.02em !important;
        line-height: 1 !important;
        white-space: nowrap !important;
        box-sizing: border-box !important;
        border: 2px solid var(--white, #FFFFFF) !important;
    }

    .v3-upload-btn {
        background-color: var(--eucalyptus);
        color: var(--white) !important;
        padding: 11px 22px;
        border-radius: 6px;
        font-family: 'DM Sans', 'Figtree', sans-serif;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        line-height: 1.4;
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
        font-family: 'DM Sans', 'Figtree', sans-serif;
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
        color: var(--charcoal) !important;
        padding: 3px 6px;
        border-radius: 4px;
    }

    .v3-mega-list a:hover {
        color: var(--eucalyptus) !important;
        background-color: var(--pale-eucalyptus);
        text-decoration: underline;
        text-decoration-color: var(--dusty-pink);
        text-underline-offset: 4px;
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

    @media (max-width: 1120px) {
        .v3-nav {
            gap: 2px;
        }

        .v3-nav-link {
            padding: 6px 8px;
            font-size: 13.5px;
        }
    }

    @media (max-width: 1024px) {
        .v3-header.v3-menu-open {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1060;
        }

        .container-v3-header {
            padding: 0 24px;
        }

        .v3-header-inner {
            padding: 6px 0;
            position: static;
        }

        .v3-logo-brand-img {
            height: 64px;
            width: auto;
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

    @media (max-width: 767px) {
        .container-v3-header {
            padding: 0 18px;
        }
    }
</style>

<!-- Top Announcement Strip -->
<div class="v3-promo-bar" style="cursor: pointer;" onclick="openAugustPromotion()">
    <a href="javascript:void(0);">New here? Get 10% off your first order</a>
</div>

<!-- Header & Navigation -->
<header class="v3-header">
    <div class="container-v3-header">
        <div class="v3-header-inner">
            <a href="{{ url('/') }}" class="v3-logo-link">
                <img src="{{ asset('assets/images/logo-shadows-v3.png') }}?v=4" alt="Shadows Affordable Memories - Community Art, History & Creative Gallery" class="v3-logo-brand-img">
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
                        <a href="{{ url('/#camera-clubs') }}" class="v3-nav-link">
                            <span class="v3-mob-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                            <span>Camera Clubs</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('our-products/scrapbook-page-printing') }}" class="v3-nav-link">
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
                    @if(Auth::check())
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
                    @endif
                </ul>

                <div class="v3-header-actions">
                    <a href="{{ route('cart') }}" class="v3-cart-icon-link" aria-label="View shopping cart" title="Shopping Cart">
                        <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                        <span class="kt-cart-total v3-cart-badge">{{ $CartCount > 99 ? '99+' : $CartCount }}</span>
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
        var isClaimed = {{ auth()->user()->is_august_coupon == 1 ? 'true' : 'false' }} || (el && el.getAttribute('data-coupon-claimed') === '1');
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
            <div class="modal-header" style="background: var(--eucalyptus, #506B5B); color: #FFFFFF; border-bottom: 3px solid var(--dusty-pink, #E1B1BA); min-height: 58px; padding: 12px 20px;">
                <h5 class="modal-title mb-0" id="v3NoticeTitle" style="font-family: 'Marcellus', Georgia, serif; font-size: 19px; color: #FFFFFF;">Notice</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center" style="padding: 20px 24px 22px; background: #FFFFFF;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--warm-ivory, #FAF7F0); border: 1px solid #E2E6E1; color: var(--eucalyptus, #506B5B); display: inline-flex; align-items: center; justify-content: center; font-size: 17px; margin-bottom: 12px;">
                    <i class="fa-solid fa-gift" aria-hidden="true"></i>
                </div>
                <p id="v3NoticeMessage" style="font-family: 'Figtree', 'DM Sans', sans-serif; font-size: 16px; line-height: 1.6; color: var(--charcoal, #303632); margin: 0 0 18px;"></p>
                <button type="button" id="v3NoticeActionBtn" class="btn" style="background: var(--eucalyptus, #506B5B); color: #FFFFFF; border: none; border-radius: 6px; padding: 8px 24px; min-width: 96px; font-size: 14px; font-weight: 600;">OK</button>
            </div>
        </div>
    </div>
</div>

@auth
@if(auth()->user()->is_august_coupon != 1)
<div id="augustPromotionPopup" class="modal fade" tabindex="-1" aria-hidden="true" data-coupon-claimed="{{ auth()->check() && auth()->user()->is_august_coupon == 1 ? '1' : '0' }}" style="z-index: 9999999 !important;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 900px;">
        <div class="modal-content" style="border-radius: 16px; border: 1px solid #E2E6E1; overflow: hidden; box-shadow: 0 24px 54px rgba(48, 54, 50, 0.24);">
            <div class="modal-header" style="background: var(--eucalyptus, #506B5B); color: #FFFFFF; border-bottom: 3px solid var(--dusty-pink, #E1B1BA); padding: 14px 22px;">
                <h5 class="modal-title mb-0" style="font-family: 'Marcellus', Georgia, serif; font-size: 20px; color: #FFFFFF;">
                    <i class="fa-solid fa-gift me-2" style="color: var(--dusty-pink, #E1B1BA);"></i>{{ date('M Y') }} Special Promotion
                </h5>
                <button type="button" class="btn-close btn-close-white close-august-popup" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 0; background: #FFFFFF;">
                <div class="row g-0 align-items-stretch">
                    <div class="col-md-6 d-flex align-items-center justify-content-center" style="background: var(--warm-ivory, #FAF7F0); padding: 12px; border-right: 1px solid #ECEAE4;">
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
                                <input type="email"
                                    class="form-control"
                                    id="promotionEmail"
                                    placeholder="Enter your email address"
                                    required
                                    style="padding: 10px 12px; border-radius: 6px; border: 1px solid #D3D8D3; font-size: 14px; color: #303632;">
                            </div>
                            <button type="submit"
                                class="btn w-100"
                                style="background: var(--eucalyptus, #506B5B); border: none; padding: 11px 20px; border-radius: 6px; font-weight: 600; color: #FFFFFF; font-size: 14px;">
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
<script>
    (function () {
        if (window.__augustPromoBound) return;
        window.__augustPromoBound = true;

        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || form.id !== 'augustPromotionForm') return;

            e.preventDefault();
            e.stopPropagation();

            var emailInput = document.getElementById('promotionEmail');
            var submitBtn = form.querySelector('button[type="submit"]');
            var successBox = document.getElementById('successMessage');
            var errorBox = document.getElementById('errorMessage');
            var errorText = document.getElementById('errorText');
            if (!submitBtn || submitBtn.disabled) return;

            var originalHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.8';
            submitBtn.style.cursor = 'not-allowed';
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1" aria-hidden="true"></i> Sending...';

            fetch('{{ route("august.promotion.email") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    email: emailInput ? emailInput.value : '',
                    _token: '{{ csrf_token() }}'
                })
            })
            .then(function (res) {
                return res.json().then(function (data) {
                    return { ok: res.ok, data: data };
                });
            })
            .then(function (result) {
                var response = result.data || {};
                var resetBtn = function () {
                    submitBtn.innerHTML = originalHtml;
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '';
                    submitBtn.style.cursor = '';
                };
                if (result.ok && response.success) {
                    if (successBox) successBox.style.display = 'block';
                    if (errorBox) errorBox.style.display = 'none';
                    var popupEl = document.getElementById('augustPromotionPopup');
                    if (popupEl) popupEl.setAttribute('data-coupon-claimed', '1');
                    resetBtn();

                    setTimeout(function () {
                        if (!popupEl) return;
                        if (window.bootstrap && bootstrap.Modal) {
                            var inst = (bootstrap.Modal.getInstance && bootstrap.Modal.getInstance(popupEl)) || new bootstrap.Modal(popupEl);
                            inst.hide();
                        } else if (window.jQuery && jQuery.fn && jQuery.fn.modal) {
                            jQuery(popupEl).modal('hide');
                        }
                    }, 3000);
                } else {
                    if (errorText) errorText.textContent = response.message || 'An error occurred';
                    if (errorBox) errorBox.style.display = 'block';
                    if (successBox) successBox.style.display = 'none';
                    resetBtn();
                }
            })
            .catch(function () {
                if (errorText) errorText.textContent = 'An error occurred. Please try again.';
                if (errorBox) errorBox.style.display = 'block';
                if (successBox) successBox.style.display = 'none';
                submitBtn.innerHTML = originalHtml;
                submitBtn.disabled = false;
                submitBtn.style.opacity = '';
                submitBtn.style.cursor = '';
            });
        }, true);
    })();
</script>
@endif
@endauth