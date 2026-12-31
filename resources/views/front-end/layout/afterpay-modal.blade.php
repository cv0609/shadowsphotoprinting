<div id="afterpay-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="afterpayModalTitle" aria-hidden="true" style="z-index: 9999999 !important;">
    <style>
        #afterpay-modal .modal-dialog {
            margin: 16px auto !important;
            max-width: min(780px, calc(100vw - 24px)) !important;
            width: 100% !important;
        }

        #afterpay-modal .modal-content {
            width: 100% !important;
            margin: 0 auto !important;
            padding: 0 !important;
            border-radius: 10px !important;
            border: 0 !important;
            background: #E4EAD8 !important;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.28) !important;
            max-height: calc(100vh - 32px);
            overflow-y: auto;
            position: relative;
        }

        #afterpay-modal .sail-modal-header {
            border-bottom: 0 !important;
            padding: 26px 24px 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            position: relative !important;
            z-index: 20;
            background: transparent !important;
        }

        #afterpay-modal .afterpay-modal-logo {
            margin: 0 auto !important;
            text-align: center !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
        }

        #afterpay-modal #close-sail-modal {
            position: absolute !important;
            top: 14px !important;
            right: 14px !important;
            width: 34px !important;
            height: 34px !important;
            border-radius: 50% !important;
            background: transparent !important;
            border: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            padding: 0 !important;
            margin: 0 !important;
            z-index: 25;
            pointer-events: auto;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        #afterpay-modal #close-sail-modal:hover {
            background: rgba(0, 25, 58, 0.08) !important;
            transform: scale(1.06);
        }

        #afterpay-modal .modal-body.model-body-after {
            padding: 20px 36px 36px !important;
            text-align: center !important;
        }

        #afterpay-modal h3.afterpay-modal-headline {
            color: #00193A !important;
            font-family: 'Figtree', 'DM Sans', system-ui, sans-serif !important;
            font-size: clamp(24px, 3.8vw, 40px) !important;
            font-weight: 800 !important;
            line-height: 1.15 !important;
            letter-spacing: -0.01em !important;
            padding-top: 6px !important;
            margin: 0 auto !important;
            text-align: center !important;
        }

        #afterpay-modal h3.afterpay-modal-headline span {
            display: inline;
            color: #00193A !important;
            margin-left: 6px;
        }

        #afterpay-modal h3.afterpay-modal-headline .afterpay-headline-sub {
            display: block;
            margin-top: 4px;
            margin-left: 0;
            color: #00193A !important;
        }

        #afterpay-modal .modal-body.model-body-after .model-svg-flex {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 18px !important;
            margin-top: 30px !important;
            align-items: start !important;
        }

        #afterpay-modal .modal-body.model-body-after .model-svg-flex .model-svg-center {
            width: 100% !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            padding: 4px 6px !important;
        }

        #afterpay-modal .modal-body.model-body-after .model-svg-flex img {
            width: 64px !important;
            height: 61px !important;
            object-fit: contain !important;
            display: block !important;
            margin: 0 auto !important;
        }

        #afterpay-modal .modal-body.model-body-after .model-svg-flex .model-svg-center h4 {
            color: #00193A !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            letter-spacing: 0.02em !important;
            padding-top: 12px !important;
            margin: 0 0 4px !important;
        }

        #afterpay-modal .modal-body.model-body-after .model-svg-flex .model-svg-center p {
            padding: 0 !important;
            color: #00193A !important;
            font-weight: 500 !important;
            font-size: 14px !important;
            line-height: 1.45 !important;
            margin: 0 auto !important;
            max-width: 210px !important;
            text-align: center !important;
        }

        #afterpay-modal .disclaimer {
            color: #00193A !important;
            font-size: 10.5px !important;
            line-height: 1.55 !important;
            margin-top: 28px !important;
            padding-top: 0 !important;
            border-top: 0 !important;
            text-align: center !important;
        }

        @media (max-width: 768px) {
            #afterpay-modal .modal-body.model-body-after {
                padding: 16px 22px 28px !important;
            }

            #afterpay-modal .modal-body.model-body-after .model-svg-flex {
                gap: 14px !important;
                margin-top: 24px !important;
            }
        }

        @media (max-width: 575px) {
            #afterpay-modal .sail-modal-header {
                padding: 20px 18px 0 !important;
            }

            #afterpay-modal #close-sail-modal {
                top: 10px !important;
                right: 10px !important;
                width: 32px !important;
                height: 32px !important;
            }

            #afterpay-modal .modal-body.model-body-after {
                padding: 14px 18px 24px !important;
            }

            #afterpay-modal h3.afterpay-modal-headline {
                font-size: 24px !important;
                padding-top: 4px !important;
            }

            #afterpay-modal .modal-body.model-body-after .model-svg-flex {
                grid-template-columns: 1fr !important;
                gap: 18px !important;
                margin-top: 20px !important;
            }

            #afterpay-modal .modal-body.model-body-after .model-svg-flex img {
                width: 56px !important;
                height: 54px !important;
            }

            #afterpay-modal .disclaimer {
                font-size: 10px !important;
                margin-top: 22px !important;
            }
        }
    </style>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header sail-modal-header">
                <div class="afterpay-modal-logo">
                    <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet" width="162" height="50" viewBox="0 0 100 21">
                        <path fill="#00193A" d="M89.85 20.92h-78.9a10.42 10.42 0 110-20.82h78.89a10.42 10.42 0 010 20.83v-.01z"></path>
                        <g fill="#B2FCE4">
                            <path d="M85.05 6.37L82.88 5.1l-2.2-1.27a2.2 2.2 0 00-3.3 1.9v.29c0 .16.08.3.22.38l1.03.58c.28.16.63-.04.63-.37v-.67c0-.34.36-.54.65-.38l2.02 1.16 2 1.15c.3.16.3.58 0 .75l-2 1.15-2.02 1.16a.43.43 0 01-.65-.38v-.33a2.2 2.2 0 00-3.28-1.9l-2.2 1.26-2.19 1.25a2.2 2.2 0 000 3.8l2.18 1.25 2.2 1.27a2.2 2.2 0 003.3-1.9v-.3c0-.15-.09-.3-.23-.37L78.02 14a.43.43 0 00-.64.37v.67c0 .34-.36.54-.65.38l-2-1.16-2-1.15a.43.43 0 010-.75l2-1.15 2-1.16c.3-.16.65.05.65.38v.33a2.2 2.2 0 003.3 1.9l2.2-1.26 2.17-1.25a2.2 2.2 0 000-3.8z"></path>
                            <path d="M70.77 6.78l-5.1 10.53h-2.12l1.91-3.93-3-6.6h2.17l1.93 4.42 2.1-4.42h2.11z"></path>
                            <path d="M19.8 10.5c0-1.24-.92-2.12-2.04-2.12s-2.03.9-2.03 2.14c0 1.23.91 2.14 2.03 2.14s2.03-.88 2.03-2.14m.02 3.74v-.97a3 3 0 01-2.36 1.09c-2.05 0-3.6-1.65-3.6-3.86 0-2.2 1.61-3.87 3.65-3.87.95 0 1.76.42 2.31 1.08v-.95h1.84v7.48h-1.84z"></path>
                            <path d="M30.6 12.6c-.65 0-.84-.24-.84-.87V8.4h1.2V6.78h-1.2V4.96h-1.88v1.82h-2.43v-.74c0-.63.24-.87.9-.87h.42V3.72h-.9c-1.56 0-2.3.5-2.3 2.07v1h-1.04V8.4h1.04v5.85h1.88V8.4h2.43v3.66c0 1.53.6 2.19 2.11 2.19h.97V12.6h-.37z"></path>
                            <path d="M37.35 9.85c-.13-.97-.93-1.56-1.86-1.56-.92 0-1.7.57-1.88 1.56h3.74zM33.6 11c.13 1.1.93 1.74 1.93 1.74.8 0 1.4-.37 1.76-.97h1.94c-.45 1.58-1.87 2.6-3.74 2.6a3.68 3.68 0 01-3.85-3.85 3.78 3.78 0 013.9-3.9 3.74 3.74 0 013.8 4.38H33.6z"></path>
                            <path d="M51.35 10.5c0-1.2-.9-2.12-2.03-2.12-1.12 0-2.03.9-2.03 2.14 0 1.23.9 2.14 2.03 2.14 1.12 0 2.03-.93 2.03-2.14m-5.92 6.79V6.78h1.84v.97a2.97 2.97 0 012.36-1.1c2.02 0 3.6 1.65 3.6 3.85s-1.6 3.87-3.65 3.87a2.9 2.9 0 01-2.26-1v3.93h-1.9.01z"></path>
                            <path d="M59.86 10.5c0-1.24-.9-2.12-2.03-2.12-1.12 0-2.04.9-2.04 2.14 0 1.23.92 2.14 2.04 2.14s2.03-.88 2.03-2.14m.02 3.74v-.97a3 3 0 01-2.36 1.09c-2.05 0-3.6-1.65-3.6-3.86 0-2.2 1.61-3.87 3.64-3.87.96 0 1.76.42 2.32 1.08v-.95h1.84v7.48h-1.84z"></path>
                            <path d="M42.11 7.5s.47-.86 1.62-.86c.5 0 .8.17.8.17v1.9s-.69-.42-1.32-.33c-.64.09-1.04.67-1.04 1.45v4.42h-1.9V6.78h1.84v.73z"></path>
                        </g>
                    </svg>
                </div>
                <button type="button" class="close" id="close-sail-modal" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" onclick="window.closeAfterpayModal && window.closeAfterpayModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" focusable="false" width="18" height="18" viewBox="0 0 30 30" aria-hidden="true">
                        <line x1="2" y1="2" x2="28" y2="28" stroke="#808284" stroke-linecap="round" stroke-width="2"></line>
                        <line x1="2" y1="28" x2="28" y2="2" stroke="#808284" stroke-linecap="round" stroke-width="2"></line>
                    </svg>
                </button>
            </div>
            <div class="modal-body model-body-after">
                <div class="model-body-main">
                    <h3 class="afterpay-modal-headline" id="afterpayModalTitle">
                        BUY NOW.<span>PAY IT IN 4</span>
                        <span class="afterpay-headline-sub">INTEREST-FREE INSTALMENTS</span>
                    </h3>
                    <div class="model-svg-flex">
                        <div class="model-svg-center">
                            <span>
                                <img src="{{ asset('afterpay-1.png') }}" alt="Choose Afterpay at checkout">
                            </span>
                            <h4>CHOOSE AFTERPAY</h4>
                            <p>At checkout.</p>
                        </div>
                        <div class="model-svg-center">
                            <span>
                                <img src="{{ asset('afterpay-2.png') }}" alt="Login or sign up for Afterpay">
                            </span>
                            <h4>LOGIN OR SIGN UP</h4>
                            <p>Free and simple to apply.</p>
                        </div>
                        <div class="model-svg-center">
                            <span>
                                <img src="{{ asset('afterpay.png') }}" alt="Pay it in 4 instalments with Afterpay">
                            </span>
                            <h4>PAY IT IN 4</h4>
                            <p>Approx every 2 weeks.</p>
                        </div>
                    </div>
                    <div class="disclaimer">
                        SEE YOUR PAYMENT SCHEDULE FOR FULL BREAKDOWN OF YOUR INSTALMENTS AND DUE DATES IN THE AFTERPAY APP OR WEB PORTAL AFTER YOU CHECK OUT. YOUR INSTALMENTS AND DUE DATES WILL TAKE INTO ACCOUNT YOUR PREFERRED PAYMENT DATE, AND WHETHER NO PAYMENT UPFRONT OR HIGHER UPFRONT PAYMENT APPLIES.<br><br>LATE FEES, ELIGIBILITY CRITERIA AND T&amp;CS APPLY. AUSTRALIAN CREDIT LICENCE 527911.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    window.closeAfterpayModal = function () {
        var el = document.getElementById('afterpay-modal');
        if (!el) return;
        try {
            if (window.bootstrap && bootstrap.Modal) {
                var inst = (bootstrap.Modal.getInstance && bootstrap.Modal.getInstance(el)) || bootstrap.Modal.getOrCreateInstance(el);
                if (inst) inst.hide();
            }
        } catch (e) {}
        try {
            if (window.jQuery && jQuery.fn && jQuery.fn.modal) {
                jQuery(el).modal('hide');
            }
        } catch (e) {}
        el.classList.remove('show');
        el.style.display = 'none';
        el.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
        var backdrops = document.querySelectorAll('.modal-backdrop');
        for (var i = 0; i < backdrops.length; i++) {
            backdrops[i].parentNode.removeChild(backdrops[i]);
        }
    };
</script>
