<style>
    .container-v3 {
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
        padding: 0 clamp(24px, 5vw, 96px);
    }

    /* Footer Section */
    .v3-footer {
        background-color: var(--eucalyptus, #506B5B);
        color: rgba(255, 255, 255, 0.88);
        padding: 58px 0 34px;
        font-family: 'Figtree', 'DM Sans', sans-serif;
    }

    .v3-footer-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr 1fr 1.2fr;
        gap: 36px;
    }

    .v3-footer-logo-wrap {
        display: inline-block;
        background: var(--white, #FFFFFF);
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
        font-family: 'Figtree', 'DM Sans', sans-serif !important;
        font-size: 14.5px !important;
        line-height: 1.6 !important;
        color: rgba(255, 255, 255, 0.88) !important;
        max-width: 280px;
        margin: 0 0 18px !important;
        padding: 0 !important;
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
        font-family: 'Marcellus', Georgia, serif !important;
        font-size: 19px !important;
        font-weight: 400 !important;
        line-height: 1.3 !important;
        color: var(--white, #FFFFFF) !important;
        margin: 0 0 14px !important;
        padding: 0 !important;
    }

    .v3-footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .v3-footer-links li {
        margin-bottom: 8px;
    }

    .v3-footer a,
    .v3-footer a[href^="mailto:"],
    .v3-footer a[href^="tel:"] {
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 14.5px;
        color: rgba(255, 255, 255, 0.90) !important;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .v3-footer a:hover,
    .v3-footer a[href^="mailto:"]:hover,
    .v3-footer a[href^="tel:"]:hover {
        color: var(--dusty-pink, #E1B1BA) !important;
        text-decoration: underline;
        text-decoration-color: var(--dusty-pink, #E1B1BA);
        text-underline-offset: 4px;
    }

    .v3-footer-contact,
    .v3-footer-contact p {
        font-family: 'Figtree', 'DM Sans', sans-serif !important;
        font-size: 14.5px !important;
        line-height: 1.65 !important;
        color: rgba(255, 255, 255, 0.88) !important;
    }

    .v3-footer-contact p {
        margin: 0 0 10px !important;
        padding: 0 !important;
    }

    .v3-footer-bottom {
        margin-top: 40px;
        padding-top: 22px;
        border-top: 1px solid rgba(255, 255, 255, 0.16);
        font-family: 'Figtree', 'DM Sans', sans-serif !important;
        font-size: 13.5px !important;
        line-height: 1.5 !important;
        color: rgba(255, 255, 255, 0.78) !important;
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

    /* Hide legacy yellow scroll-to-top button */
    #button {
        display: none !important;
    }

    /* Floating Up/Down Scroller */
    .v3-scroll-controls {
        position: fixed;
        right: 16px;
        bottom: 16px;
        z-index: 1020;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .v3-scroll-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background-color: rgba(80, 107, 91, 0.88);
        backdrop-filter: blur(4px);
        color: var(--white, #FFFFFF);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(48, 54, 50, 0.16);
        transition: background-color 0.2s ease, transform 0.2s ease, opacity 0.2s ease;
    }

    .v3-scroll-btn:hover {
        background-color: var(--deep-eucalyptus, #354D40);
        transform: translateY(-2px);
    }

    .v3-scroll-btn.is-dimmed {
        opacity: 0.45;
    }

    @media (max-width: 767px) {
        .container-v3 {
            padding: 0 18px;
        }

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
</style>

<!-- Footer & Contact Section -->
<footer class="v3-footer">
    <div class="container-v3">
        <div class="v3-footer-grid">
            <div>
                <a href="{{ url('/') }}" class="v3-footer-logo-wrap">
                    <img src="{{ asset('assets/images/logo-shadows-v3.png') }}?v=4" alt="Shadows Affordable Memories" class="v3-footer-logo">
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
                    <li><a href="{{ url('our-products/scrapbook-page-printing') }}">Scrapbook Printing</a></li>
                    <li><a href="{{ url('our-products/canvas-prints') }}">Canvas Prints</a></li>
                    <li><a href="{{ route('design-your-prints') }}">Design Your Prints</a></li>
                    <li><a href="{{ url('our-products') }}">All Products</a></li>
                </ul>
            </div>

            <div>
                <h4 class="v3-footer-heading">Customer care</h4>
                <ul class="v3-footer-links">
                    <li><a href="{{ route('faqs') }}">Help &amp; FAQs</a></li>
                    <li><a href="{{ url('contact-us#shipping-delivery') }}">Shipping &amp; Delivery</a></li>
                    <li><a href="{{ url('contact-us#refunds-reprints') }}">Returns &amp; Quality</a></li>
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
})();
</script>

<!-- Newsletter Modal -->
<div class="modal fade newslatter-cls" id="newsletter-modal" aria-hidden="true"
    aria-labelledby="exampleModalToggleLabel1" tabindex="-1" style="z-index: 9999999 !important;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
            <div class="modal-header" style="border-bottom: none; padding: 12px 16px 0; justify-content: flex-end;">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="margin: 0;"></button>
            </div>
            <div class="modal-body" style="padding: 0 12px 16px; overflow: hidden;">
                <iframe width="540" height="560" src="https://9b41dcb9.sibforms.com/v2/serve/MUIFAF0bRQHiS8FTJ1clw5smAAkzOua73zwYW1kZgc3DHnfqaLy81ltuWSh_8EWCH8o55dDLuchRXGherItaVSC-gg49iCqMyDpWEpBfWReHh0ylMACRcI-YRrJW6s_39s6zgPD1L0lkoJNhrR9a1Xphzt92TU5LttpGsVUxEGRSgb1GcrFd0kw4SbIRZzI1OSPSEEkP8_4XJCVw" frameborder="0" scrolling="auto" allowfullscreen style="display: block; margin-left: auto; margin-right: auto; width: 100%; max-width: 540px; height: 560px; max-height: 82vh; border: none;"></iframe>
            </div>
        </div>
    </div>
</div>
<script>
    window.v3TogglePassword = function (btn) {
        if (!btn) return;
        var input = document.getElementById(btn.getAttribute('data-target'));
        if (!input) return;
        var isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        var icon = btn.querySelector('i, svg');
        if (icon && icon.tagName && icon.tagName.toLowerCase() === 'i') {
            icon.classList.toggle('fa-eye', !isPassword);
            icon.classList.toggle('fa-eye-slash', isPassword);
        }
        btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        btn.setAttribute('title', isPassword ? 'Hide password' : 'Show password');
    };
</script>

<!-- Image Viewer Modal -->
<div id="ImgViewer" class="modal fade" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" id="modal-close">&times;</button>
        </div>
        <div class="modal-body">
          <img src="" alt="image" id="modal-img">
        </div>
      </div>
    </div>
</div>

<!-- Login / Register Modal -->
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
        border-bottom: 2px solid #C8D2CB !important;
        padding: 16px 24px !important;
        background: linear-gradient(135deg, #506B5B 0%, #354D40 100%) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 14px !important;
        position: relative;
        z-index: 10;
    }
    #login-form .v3-login-header-brand {
        display: flex !important;
        align-items: center !important;
        gap: 13px !important;
        min-width: 0;
    }
    #login-form .v3-login-header-icon {
        width: 42px !important;
        height: 42px !important;
        border-radius: 50% !important;
        background: rgba(255, 255, 255, 0.09) !important;
        border: 1px solid rgba(255, 255, 255, 0.16) !important;
        color: #FAF7F0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 20px !important;
        flex: 0 0 42px !important;
    }
    #login-form .v3-login-header-text {
        min-width: 0;
    }
    #login-form .v3-login-modal-title {
        margin: 0 !important;
        font-family: 'Marcellus', Georgia, serif !important;
        font-size: 23px !important;
        font-weight: 400 !important;
        color: #FFFFFF !important;
        letter-spacing: 0.01em;
        line-height: 1.2 !important;
    }
    #login-form .v3-login-modal-subtitle {
        margin: 2px 0 0 !important;
        font-family: 'Figtree', 'DM Sans', sans-serif !important;
        font-size: 13px !important;
        font-weight: 400 !important;
        color: #DCE7E0 !important;
        line-height: 1.35 !important;
    }
    @media (max-width: 575px) {
        #login-form .modal-header {
            padding: 12px 14px !important;
            gap: 10px !important;
        }
        #login-form .v3-login-header-brand {
            gap: 10px !important;
        }
        #login-form .v3-login-header-icon {
            width: 34px !important;
            height: 34px !important;
            flex: 0 0 34px !important;
            font-size: 15px !important;
        }
        #login-form .v3-login-modal-title {
            font-size: 16.5px !important;
            white-space: nowrap;
        }
        #login-form .v3-login-modal-subtitle {
            font-size: 11px !important;
        }
        #login-form .v3-login-close-btn {
            width: 30px !important;
            height: 30px !important;
            flex: 0 0 30px !important;
        }
    }
    #login-form .v3-login-close-btn {
        width: 34px !important;
        height: 34px !important;
        padding: 0 !important;
        margin: 0 !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        border-radius: 50% !important;
        background: rgba(255, 255, 255, 0.14) !important;
        color: #FFFFFF !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer;
        flex: 0 0 34px !important;
        position: relative;
        z-index: 11;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
    }
    #login-form .v3-login-close-btn:hover {
        background: rgba(107, 138, 120, 0.55) !important;
        border-color: rgba(220, 231, 224, 0.45) !important;
        transform: scale(1.05);
    }
    #login-form .v3-login-close-btn:focus-visible {
        outline: 2px solid rgba(255, 255, 255, 0.6) !important;
        outline-offset: 2px;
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
    #login-form .v3-password-wrap {
        position: relative !important;
        width: 100% !important;
    }
    #login-form .v3-password-wrap input {
        padding-right: 42px !important;
    }
    #login-form .v3-password-toggle {
        position: absolute !important;
        right: 10px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: 0 !important;
        color: #506B5B !important;
        cursor: pointer !important;
        padding: 4px 6px !important;
        line-height: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 15px !important;
        z-index: 5 !important;
    }
    #login-form .v3-password-toggle:hover {
        color: #354D40 !important;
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
    #login-form .v3-remember-row span {
        display: inline-block !important;
        width: auto !important;
        margin: 0 !important;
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
    #login-form .login-btn:disabled {
        opacity: 0.78 !important;
        cursor: not-allowed !important;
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
<div class="login-popup">
    <div class="modal" id="login-form" style="z-index: 9999999 !important;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="v3-login-header-brand">
                        <span class="v3-login-header-icon" aria-hidden="true">
                            <i class="fas fa-camera-retro"></i>
                        </span>
                        <div class="v3-login-header-text">
                            <h5 class="v3-login-modal-title">Welcome to Shadows</h5>
                            <p class="v3-login-modal-subtitle">Affordable Memories, Beautiful Prints</p>
                        </div>
                    </div>
                    <button type="button" class="v3-login-close-btn mfp-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M2 2L12 12M12 2L2 12" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
                <div class="woocommerce-notices-wrapper">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="customer_login">
                                <div class="woocommerce-form">
                                    <h2>Login</h2>
                                    <span class="text-success fw-semibold d-block mb-2" id="login-success"></span>
                                    <span class="text-danger" id="login-error"></span>
                                    <form action="#" method="post" class="input-color">
                                        <div class="woocommerce-wrapper">
                                            <label for="username-pop">Username or email address *</label>
                                            <input type="text" name="name" id="login-name" placeholder="Enter username">
                                            <span class="text-danger d-none error" id="login-name-error"></span>
                                        </div>
                                        <div class="woocommerce-wrapper">
                                            <label for="login-password">Password*</label>
                                            <div class="v3-password-wrap">
                                                <input type="password" name="password" id="login-password" placeholder="Enter password">
                                                <button type="button" class="v3-password-toggle" data-target="login-password" onclick="window.v3TogglePassword && window.v3TogglePassword(this)" aria-label="Show password" title="Show password">
                                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                            <span class="text-danger d-none error" id="login-email-error"></span>
                                        </div>
                                        <div class="woocommerce-wrapper">
                                            <button type="button" id="login" class="login-btn">Login</button>
                                        </div>
                                        <div class="woocommerce-wrapper v3-remember-row">
                                            <input type="checkbox">
                                            <span>Remember me</span>
                                        </div>
                                        <p class="woocommerce-LostPassword lost_password">
                                            <a href="{{route('forgot-password')}}">Lost your password?</a>
                                        </p>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="customer_login">
                                <div class="woocommerce-form">
                                    <h2>Register</h2>
                                    <span class="text-success" id="register-success"></span>
                                    <form action="" method="post" class="input-color">
                                        @csrf
                                        <div class="woocommerce-wrapper">
                                            <label for="username-pop">Username *</label>
                                            <input type="text" name="name" id="register-name" placeholder="Enter usename">
                                            <span class="text-danger d-none error" id="register-name-error"></span>
                                        </div>
                                        <div class="woocommerce-wrapper">
                                            <label for="username-pop">Email address *</label>
                                            <input type="text" name="email" id="register-email" placeholder="Enter email address">
                                            <span class="text-danger d-none error" id="register-email-error"></span>
                                        </div>
                                        <div class="woocommerce-wrapper">
                                            <label for="register-password">Password *</label>
                                            <div class="v3-password-wrap">
                                                <input type="password" name="password" id="register-password" placeholder="Enter password">
                                                <button type="button" class="v3-password-toggle" data-target="register-password" onclick="window.v3TogglePassword && window.v3TogglePassword(this)" aria-label="Show password" title="Show password">
                                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                            <span class="text-danger d-none error" id="register-password-error"></span>
                                        </div>
                                        <div class="woocommerce-wrapper">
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
<script>
    window.v3TogglePassword = function (btn) {
        if (!btn) return;
        var input = document.getElementById(btn.getAttribute('data-target'));
        if (!input) return;
        var isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        var icon = btn.querySelector('i, svg');
        if (icon && icon.tagName && icon.tagName.toLowerCase() === 'i') {
            icon.classList.toggle('fa-eye', !isPassword);
            icon.classList.toggle('fa-eye-slash', isPassword);
        }
        btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        btn.setAttribute('title', isPassword ? 'Hide password' : 'Show password');
    };
</script>
