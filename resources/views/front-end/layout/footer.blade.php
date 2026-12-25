<style>
    .container-v3 {
        width: 100%;
        max-width: 100%;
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
        background-color: var(--eucalyptus, #506B5B);
        color: var(--white, #FFFFFF);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        cursor: pointer;
        box-shadow: 0 6px 16px rgba(48, 54, 50, 0.22);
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
    #login-form .modal-header {
        position: relative;
        z-index: 10;
    }
    #login-form .btn-close {
        width: 34px;
        height: 34px;
        padding: 0;
        cursor: pointer;
        position: relative;
        z-index: 11;
    }
</style>
<div class="login-popup">
    <div class="modal" id="login-form" style="z-index: 9999999 !important;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close mfp-close" data-bs-dismiss="modal"></button>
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
                                            <label for="username-pop">Password*</label>
                                            <input type="password" name="password" id="login-password" placeholder="Enter password">
                                            <span class="text-danger d-none error" id="login-email-error"></span>
                                        </div>
                                        <div class="woocommerce-wrapper">
                                            <button type="button" id="login" class="login-btn">Login</button>
                                        </div>
                                        <div class="woocommerce-wrapper">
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
                                            <label for="username-pop">Password *</label>
                                            <input type="password" name="password" id="register-password" placeholder="Enter password">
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
