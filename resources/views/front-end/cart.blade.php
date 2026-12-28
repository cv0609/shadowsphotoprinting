@extends('front-end.layout.main')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/cart-shipping.css') }}?v=5">
<style>
:root {
    --v3-eucalyptus: #506B5B;
    --v3-deep-eucalyptus: #354D40;
    --v3-warm-ivory: #FAF7F0;
    --v3-pale-eucalyptus: #E3EAE4;
    --v3-dusty-pink: #E1B1BA;
    --v3-charcoal: #303632;
    --v3-muted: #4F5852;
}

body,
.main-page,
section.coupon-main,
.coupon-inner {
    background-color: #FFFFFF !important;
    color: var(--v3-charcoal) !important;
    font-family: 'Figtree', 'DM Sans', sans-serif;
}

section.coupon-main > .container {
    max-width: 1600px !important;
    margin: 0 auto !important;
    padding: 0 clamp(24px, 5vw, 96px) !important;
}

.coupon-inner {
    padding: 32px 0 56px !important;
}

.coupon-wrapper {
    background-color: var(--v3-pale-eucalyptus) !important;
    border: 1px solid rgba(80, 107, 91, 0.35) !important;
    border-radius: 10px !important;
    color: #1F4A37 !important;
}

/* Headings */
.cart-summary h2,
.cart_totals h2 {
    font-family: 'Marcellus', Georgia, serif !important;
    font-size: clamp(26px, 2.2vw, 32px) !important;
    font-weight: 400 !important;
    color: #292725 !important;
}

/* Cart Table */
.kt-woo-cart-form-wrap table {
    width: 100%;
    border-collapse: collapse;
    background: #FFFFFF !important;
    border-radius: 12px;
    overflow: hidden;
}

.kt-woo-cart-form-wrap thead th {
    color: #87374D !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    border-bottom: 1px solid #E4DEC9 !important;
    padding: 12px 10px !important;
    background: var(--v3-warm-ivory) !important;
}

.kt-woo-cart-form-wrap tbody td {
    color: var(--v3-charcoal) !important;
    border-bottom: 1px solid #ECE7DC !important;
    padding: 14px 10px !important;
    vertical-align: middle !important;
}

.main-page .coupon-main .kt-woo-cart-form-wrap tbody td a,
.main-page .coupon-main .kt-woo-cart-form-wrap tbody td.product-name a {
    color: #292725 !important;
    font-weight: 500 !important;
}

.main-page .coupon-main .kt-woo-cart-form-wrap .package-item-text {
    color: #4F5852 !important;
    font-weight: 500 !important;
}

.main-page .coupon-main .kt-woo-cart-form-wrap .package-info {
    background: transparent !important;
    color: #292725 !important;
}

.main-page .coupon-main .kt-woo-cart-form-wrap .package-name {
    color: #87374D !important;
}

.main-page .coupon-main .kt-woo-cart-form-wrap .package-price {
    color: var(--v3-deep-eucalyptus) !important;
}

.main-page .coupon-main .kt-woo-cart-form-wrap tr.package-separator td {
    height: 34px !important;
    background: #F7F6F0 !important;
    border-top: none !important;
    border-bottom: none !important;
    position: relative !important;
    padding: 0 16px !important;
    vertical-align: middle !important;
}

.main-page .coupon-main .kt-woo-cart-form-wrap tr.package-separator td::before {
    content: none !important;
    display: none !important;
}

.v3-package-divider {
    display: flex;
    align-items: center;
    gap: 14px;
    width: 100%;
    height: 34px;
    pointer-events: none;
    user-select: none;
}

.v3-package-divider-line {
    flex: 1;
    height: 1px;
    background-color: #DED7C8;
}

.v3-package-divider-label {
    background-color: #526F60;
    color: #FFFFFF;
    font-family: 'Figtree', 'DM Sans', sans-serif;
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.9px;
    line-height: 1;
    padding: 4px 10px;
    border-radius: 12px;
    white-space: nowrap;
}

.kt-woo-cart-form-wrap tbody td.product-thumbnail img {
    border-radius: 8px !important;
    border: 1px solid #E4DEC9 !important;
    background: var(--v3-warm-ivory);
}

.main-page .coupon-main .kt-woo-cart-form-wrap tbody td.product-remove a,
.kt-woo-cart-form-wrap .product-remove a.remove {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    width: 26px !important;
    height: 26px !important;
    border-radius: 6px !important;
    border: 1px solid #D8CFC0 !important;
    background: var(--v3-warm-ivory) !important;
    color: #87374D !important;
    font-size: 16px !important;
    line-height: 1 !important;
    text-decoration: none !important;
    transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease !important;
}

.main-page .coupon-main .kt-woo-cart-form-wrap tbody td.product-remove a:hover,
.kt-woo-cart-form-wrap .product-remove a.remove:hover {
    background: #87374D !important;
    border-color: #87374D !important;
    color: #FFFFFF !important;
}

.kt-woo-cart-form-wrap .quantity input.qty,
.kt-woo-cart-form-wrap input[type="number"] {
    background-color: #FFFFFF !important;
    color: var(--v3-charcoal) !important;
    border: 1px solid #C8D2CB !important;
    border-radius: 6px !important;
    padding: 6px 10px !important;
    font-weight: 600 !important;
}

.kt-woo-cart-form-wrap .quantity input.qty:focus,
.kt-woo-cart-form-wrap input[type="number"]:focus,
#coupon_code:focus,
#gift_card_code:focus {
    border-color: var(--v3-eucalyptus) !important;
    box-shadow: 0 0 0 3px rgba(80, 107, 91, 0.16) !important;
    outline: none !important;
}

/* Promo & Gift Card Toggles */
.toggle-discount-link {
    color: var(--v3-deep-eucalyptus) !important;
}
.toggle-discount-link:hover {
    color: #87374D !important;
}
.toggle-discount-link .toggle-chevron {
    transition: transform 0.2s ease;
}

#coupon_code,
#gift_card_code {
    background: #FFFFFF !important;
    border: 1px solid #C8D2CB !important;
    color: var(--v3-charcoal) !important;
    border-radius: 6px !important;
}

/* Buttons */
.button.satay3,
#apply_coupon,
#apply_gift_card,
.wc-proceed-to-checkout .checkout-button {
    background-color: var(--v3-eucalyptus) !important;
    border: 1px solid var(--v3-eucalyptus) !important;
    color: #FFFFFF !important;
    border-radius: 6px !important;
    font-weight: 600 !important;
    transition: background-color 0.2s ease, border-color 0.2s ease !important;
}

.button.satay3:hover,
#apply_coupon:hover,
#apply_gift_card:hover,
.wc-proceed-to-checkout .checkout-button:hover {
    background-color: var(--v3-deep-eucalyptus) !important;
    border-color: var(--v3-deep-eucalyptus) !important;
    color: #FFFFFF !important;
}

#clear_cart_top,
#clear_cart {
    background-color: var(--v3-warm-ivory) !important;
    border: 1px solid #C8D2CB !important;
    color: var(--v3-charcoal) !important;
}

#clear_cart_top:hover,
#clear_cart:hover {
    background-color: #FAF2F4 !important;
    border-color: #C94A4A !important;
    color: #A83838 !important;
}

/* Right Order Summary Sidebar */
.cart-collaterals {
    background-color: #FAF7F0 !important;
    border: 1px solid #E4DEC9 !important;
    border-radius: 12px !important;
    padding: 20px !important;
    box-shadow: 0 10px 28px rgba(48, 54, 50, 0.06) !important;
    color: var(--v3-charcoal) !important;
}

.cart-collaterals .cart_totals {
    background: transparent !important;
    border: none !important;
    border-radius: 0 !important;
    padding: 0 !important;
    box-shadow: none !important;
    margin: 0 !important;
}

.cart-collaterals .cart_totals h2 {
    margin: 0 0 16px !important;
    font-size: 26px !important;
    line-height: 1.2 !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals table {
    width: 100% !important;
    border-collapse: collapse !important;
    margin: 0 !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals table,
.main-page .coupon-main .coupon-inner .cart-collaterals table tr,
.main-page .coupon-main .coupon-inner .cart-collaterals table th,
.main-page .coupon-main .coupon-inner .cart-collaterals table td,
.main-page .coupon-main .coupon-inner .cart-collaterals p,
.main-page .coupon-main .coupon-inner .cart-collaterals label,
.main-page .coupon-main .coupon-inner .cart-collaterals span,
.main-page .coupon-main .coupon-inner .cart-collaterals strong,
.main-page .coupon-main .coupon-inner .cart-collaterals .test-total-label,
.main-page .coupon-main .coupon-inner .cart-collaterals .test-total-amount,
.main-page .coupon-main .coupon-inner .cart-collaterals .choose-prefered-option-heading {
    background-color: transparent !important;
    color: var(--v3-charcoal) !important;
    border-color: #E4DEC9 !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals table th {
    text-align: left !important;
    font-weight: 500 !important;
    font-size: 14.5px !important;
    padding: 10px 0 !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals table td {
    text-align: right !important;
    font-weight: 600 !important;
    font-size: 14.5px !important;
    padding: 10px 0 !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals tr.cart-subtotal,
.main-page .coupon-main .coupon-inner .cart-collaterals tr.shipping-cost-row,
.main-page .coupon-main .coupon-inner .cart-collaterals tr.cart-discount {
    border-bottom: 1px solid #E4DEC9 !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .order-total {
    border-top: 1px solid #D8CFC0 !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .order-total th,
.main-page .coupon-main .coupon-inner .cart-collaterals .order-total td,
.main-page .coupon-main .coupon-inner .cart-collaterals .order-total strong,
.main-page .coupon-main .coupon-inner .cart-collaterals .order-total span,
.main-page .coupon-main .coupon-inner .cart-collaterals .order-total bdi {
    color: #292725 !important;
    font-size: 22px !important;
    font-weight: 600 !important;
    padding-top: 14px !important;
    padding-bottom: 14px !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .cart-discount th {
    color: var(--v3-charcoal) !important;
    font-weight: 500 !important;
    padding: 11px 0 !important;
    vertical-align: middle !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .cart-discount td {
    color: #2E5A44 !important;
    font-weight: 600 !important;
    padding: 11px 0 !important;
    vertical-align: middle !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .cart-discount td span {
    color: #2E5A44 !important;
}

/* Shipping & Pickup Compact Selectable Cards */
.main-page .coupon-main .coupon-inner .cart-collaterals .rad-btns-box {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 10px !important;
    width: 100% !important;
    margin: 6px 0 4px !important;
    padding: 0 !important;
    background: transparent !important;
    border: none !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .rad-btns {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    background: #FFFFFF !important;
    border: 1.5px solid #D8CFC0 !important;
    border-radius: 10px !important;
    padding: 9px 12px !important;
    cursor: pointer !important;
    transition: background-color 0.2s ease, border-color 0.2s ease !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .rad-btns:hover {
    border-color: #526F60 !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .rad-btns:has(input:checked) {
    background: #E3EAE4 !important;
    border-color: #526F60 !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .rad-btns label {
    margin: 0 !important;
    cursor: pointer !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    flex: 1;
    text-align: left !important;
}

/* Shipping Methods (Snail / Express) */
.main-page .coupon-main .coupon-inner .cart-collaterals tr.shipping-section td {
    text-align: left !important;
    padding: 10px 0 12px !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .shipping-options {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    padding: 0 !important;
    margin: 6px 0 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 6px !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .shipping-option {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    width: 100% !important;
    padding: 8px 12px !important;
    margin: 0 !important;
    background: #FFFFFF !important;
    border: 1.5px solid #E4DEC9 !important;
    border-radius: 10px !important;
    font-size: 13.5px !important;
    cursor: pointer !important;
    transition: background-color 0.2s ease, border-color 0.2s ease !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .shipping-option:hover {
    border-color: #526F60 !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .shipping-option:has(input:checked) {
    background: #E3EAE4 !important;
    border-color: #526F60 !important;
}

.main-page .coupon-main .coupon-inner .cart-collaterals .choose-prefered-option-heading {
    font-size: 13.5px !important;
    font-weight: 600 !important;
    margin-bottom: 6px !important;
    display: block !important;
}

.wc-proceed-to-checkout {
    margin-top: 16px !important;
}

.wc-proceed-to-checkout .checkout-button {
    width: 100% !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 13px 20px !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    border-radius: 10px !important;
    background-color: #526F60 !important;
    border-color: #526F60 !important;
}

.wc-proceed-to-checkout .checkout-button:hover {
    background-color: #354D40 !important;
    border-color: #354D40 !important;
}

.shopping_btn_cstm {
    margin-top: 12px !important;
}

.shopping_btn_cstm a.shop_cont_button {
    width: 100% !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 12px 20px !important;
    font-size: 14.5px !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    background-color: #FFFFFF !important;
    color: var(--v3-deep-eucalyptus) !important;
    border: 1.5px solid var(--v3-eucalyptus) !important;
    text-decoration: none !important;
    transition: background-color 0.2s ease, border-color 0.2s ease !important;
}

.shopping_btn_cstm a.shop_cont_button:hover {
    background-color: var(--v3-pale-eucalyptus) !important;
    border-color: var(--v3-deep-eucalyptus) !important;
    color: var(--v3-deep-eucalyptus) !important;
}

/* V3 Cart Toast Notification (Top-Center / Mid) */
#cart-toast-container {
    position: fixed !important;
    top: 116px !important;
    left: 50% !important;
    right: auto !important;
    bottom: auto !important;
    transform: translateX(-50%) !important;
    z-index: 999999 !important;
    width: auto !important;
    max-width: 92vw !important;
}

.v3-cart-toast {
    background-color: var(--v3-deep-eucalyptus) !important;
    color: #FFFFFF !important;
    border: 1px solid var(--v3-eucalyptus) !important;
    border-radius: 10px !important;
    box-shadow: 0 12px 28px rgba(48, 54, 50, 0.24) !important;
    font-family: 'Figtree', 'DM Sans', sans-serif !important;
    min-width: 0 !important;
    width: auto !important;
    max-width: 92vw !important;
}

.v3-cart-toast--error {
    background-color: #9B2C2C !important;
    border-color: #742A2A !important;
}

.v3-cart-toast .toast-body {
    color: #FFFFFF !important;
    font-weight: 500 !important;
    font-size: 14px !important;
}

.v3-cart-toast .btn-close {
    filter: invert(1) grayscale(100%) brightness(200%) !important;
    opacity: 0.9 !important;
}
.cart_totals .cart-discount td {
    white-space: nowrap !important;
}
.cart_totals .reset-coupon {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    width: 15px;
    height: 15px;
    font-size: 11px;
    line-height: 1;
    color: #ef4444 !important;
    border: 1px solid #ef4444 !important;
    border-radius: 50% !important;
    text-decoration: none;
    margin: 0 0 0 6px !important;
    vertical-align: middle;
}
.cart_totals .reset-coupon:hover {
    background-color: #ef4444 !important;
    color: #ffffff !important;
}

.cart_totals input[type="radio"] {
    accent-color: var(--v3-eucalyptus) !important;
}

.cart_totals .shipping-option,
.cart_totals .rad-btns-box {
    background-color: #FFFFFF !important;
    border-color: #E4DEC9 !important;
    color: var(--v3-charcoal) !important;
    border-radius: 8px !important;
}

.wc-proceed-to-checkout .checkout-button {
    width: 100% !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 13px 20px !important;
    font-size: 15px !important;
    border-radius: 8px !important;
}

.v3-mob-label {
    display: none;
}

@media (max-width: 767px) {
    .v3-desk-label {
        display: none;
    }

    .v3-mob-label {
        display: inline;
    }

    section.coupon-main > .container {
        padding: 0 14px !important;
    }

    .coupon-inner {
        padding: 20px 0 36px !important;
    }

    .cart-summary h2,
    .cart_totals h2 {
        font-size: 24px !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table {
        display: block !important;
        width: 100% !important;
        background: transparent !important;
        border-radius: 0 !important;
        overflow: visible !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > thead {
        display: none !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody {
        display: flex !important;
        flex-direction: column !important;
        gap: 12px !important;
        width: 100% !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] {
        display: grid !important;
        grid-template-columns: 64px minmax(0, 1fr) auto !important;
        column-gap: 12px !important;
        row-gap: 8px !important;
        align-items: center !important;
        background: #FFFFFF !important;
        border: 1px solid #E4DEC9 !important;
        border-radius: 12px !important;
        padding: 12px !important;
        width: 100% !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td {
        border-bottom: none !important;
        padding: 0 !important;
        min-width: 0 !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-thumbnail {
        grid-row: 1 / 3;
        grid-column: 1;
        align-self: start;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-thumbnail img {
        max-width: 64px !important;
        max-height: 64px !important;
        border-radius: 6px;
        object-fit: cover;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-name {
        grid-row: 1;
        grid-column: 2;
        font-size: 14px !important;
        line-height: 1.35 !important;
        word-break: break-word !important;
        align-self: start;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-remove {
        grid-row: 1;
        grid-column: 3;
        align-self: start;
        justify-self: end;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-price {
        display: block !important;
        grid-row: 2;
        grid-column: 2 / 4;
        font-size: 13px !important;
        color: var(--v3-muted) !important;
        padding: 0 !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-price .package-info {
        display: block !important;
        margin: 2px 0 0 !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-price .package-name {
        font-size: 13px !important;
        font-weight: 600 !important;
        line-height: 1.3 !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-price .package-price {
        font-size: 13.5px !important;
        font-weight: 700 !important;
        line-height: 1.3 !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-quantity {
        grid-row: 3;
        grid-column: 1 / 3;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        width: 100% !important;
        padding-top: 10px !important;
        border-top: 1px solid #F0EBE0 !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-quantity::before {
        content: "Qty:";
        font-size: 12.5px;
        font-weight: 500;
        color: var(--v3-muted);
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-quantity input[type="number"] {
        width: 46px !important;
        height: 32px !important;
        min-height: 0 !important;
        padding: 3px 4px !important;
        text-align: center !important;
        border: 1px solid #C8D2CB !important;
        border-radius: 6px !important;
        font-size: 13.5px !important;
        line-height: 1.2 !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr[data-product-id] > td.product-subtotal {
        grid-row: 3;
        grid-column: 3;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        width: 100% !important;
        height: 100% !important;
        text-align: right !important;
        font-weight: 600 !important;
        font-size: 14.5px !important;
        color: var(--v3-deep-eucalyptus) !important;
        padding-top: 10px !important;
        border-top: 1px solid #F0EBE0 !important;
        white-space: nowrap !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr.package-separator,
    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr.package-separator > td {
        display: block !important;
        width: 100% !important;
        border-radius: 8px !important;
        visibility: visible !important;
        opacity: 1 !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr.package-separator .v3-package-divider {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        width: 100% !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr.package-separator .v3-package-divider-line {
        display: block !important;
        flex: 1 1 auto !important;
        height: 1px !important;
        background-color: #DED7C8 !important;
    }

    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr > td.actions,
    .kt-woo-cart-form-wrap .col-lg-8 table > tbody > tr:last-child {
        display: block !important;
        width: 100% !important;
        border-bottom: none !important;
        padding: 4px 0 0 !important;
    }

    .kt-woo-cart-form-wrap .cart-action-buttons {
        display: flex !important;
        flex-direction: row !important;
        gap: 10px !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        width: 100% !important;
    }

    .kt-woo-cart-form-wrap .cart-action-buttons .button {
        flex: 1 1 0 !important;
        width: auto !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 9px 14px !important;
        font-size: 13.5px !important;
        line-height: 1.3 !important;
        text-align: center !important;
        white-space: nowrap !important;
    }

    .kt-woo-cart-form-wrap .discount-input-group {
        flex-direction: column !important;
        align-items: stretch !important;
    }

    .kt-woo-cart-form-wrap .discount-input-group .input-text,
    .kt-woo-cart-form-wrap .discount-input-group .button {
        max-width: 100% !important;
        width: 100% !important;
    }

    .cart-collaterals {
        margin-top: 24px !important;
        margin-bottom: 0 !important;
        padding: 18px 14px !important;
    }

    .cart-collaterals table {
        margin-bottom: 0 !important;
    }

    .coupon-inner {
        padding: 16px 0 20px !important;
    }

    .v3-footer {
        padding-bottom: 140px !important;
    }

    .v3-scroll-controls {
        display: none !important;
    }

    #cart-toast-container {
        top: 80px !important;
        width: calc(100vw - 28px) !important;
        max-width: 360px !important;
        padding: 0 !important;
    }

    .v3-cart-toast {
        width: 100% !important;
    }

    .v3-mobile-checkout-bar {
        position: fixed !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        z-index: 1020 !important;
        background: #FFFFFF !important;
        border-top: 1px solid #E4DEC9 !important;
        box-shadow: 0 -4px 16px rgba(48, 54, 50, 0.08) !important;
        padding: 12px 14px calc(12px + env(safe-area-inset-bottom)) !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 12px !important;
    }

    .v3-mobile-checkout-bar .wc-proceed-to-checkout {
        width: 100% !important;
        margin: 0 !important;
        order: 1 !important;
    }

    .v3-mobile-checkout-bar .shopping_btn_cstm {
        width: 100% !important;
        margin: 0 !important;
        order: 2 !important;
    }

    .v3-mobile-checkout-bar .checkout-wait-msg {
        text-align: center !important;
        font-size: 11.5px !important;
        margin: 6px 0 0 !important;
    }

    .wc-proceed-to-checkout .checkout-button {
        width: 100% !important;
        height: 44px !important;
        min-height: 44px !important;
        margin: 0 !important;
        padding: 0 16px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-color: #526F60 !important;
        border: 1.5px solid #526F60 !important;
        color: #FFFFFF !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
        text-align: center !important;
    }

    .cart-collaterals .shop_cont_button {
        width: 100% !important;
        height: 44px !important;
        min-height: 44px !important;
        margin: 0 !important;
        padding: 0 16px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-color: #FFFFFF !important;
        border: 1.5px solid #C8D2CB !important;
        color: #354D40 !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
        text-align: center !important;
    }
}

@media (max-width: 991px) {
    .cart-collaterals {
        margin-top: 24px !important;
    }

    .main-page .coupon-main .coupon-inner .cart-collaterals .shipping-option {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 8px !important;
        padding: 10px 12px !important;
        text-align: left !important;
    }

    .main-page .coupon-main .coupon-inner .cart-collaterals .shipping-option-content {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        gap: 8px !important;
        width: auto !important;
        flex: 1 1 auto !important;
        min-width: 0 !important;
    }

    .main-page .coupon-main .coupon-inner .cart-collaterals .shipping-option label {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 8px !important;
        width: 100% !important;
        margin: 0 !important;
        text-align: left !important;
    }

    .main-page .coupon-main .coupon-inner .cart-collaterals .shipping-option .shipping-price,
    .main-page .coupon-main .coupon-inner .cart-collaterals .shipping-option label .service-price {
        align-self: center !important;
        margin-top: 0 !important;
        margin-left: auto !important;
        white-space: nowrap !important;
    }
}
</style>
@endsection
@section('content')
@php
$CartService = app(App\Services\CartService::class);
$hasPhysicalItems = $cart && $cart->items && $cart->items->contains(function ($item) {
    return $item->product_type !== 'gift_card';
});
// dd($CartTotal);
// function getS3Img($str, $size){
// $str = str_replace('original', $size, $str);
// return $str;
// }
@endphp

<!-- Package Restriction Modal -->
<div class="modal fade" id="packageRestrictionModal" tabindex="-1" role="dialog" aria-labelledby="packageRestrictionModalLabel" aria-hidden="true" style="z-index: 9999999;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="max-width: 600px;">
        <div class="modal-content" style="border: 1px solid #E4DEC9; border-radius: 14px; overflow: hidden; background: #FAF7F0; box-shadow: 0 24px 60px rgba(20, 26, 22, 0.35); font-family: 'Figtree', 'DM Sans', sans-serif;">
            <div class="modal-header" style="background: #506B5B; color: #FFFFFF; border-bottom: 3px solid #E1B1BA; padding: 14px 20px;">
                <h5 class="modal-title" id="packageRestrictionModalLabel" style="margin: 0; color: #FFFFFF; font-family: 'Marcellus', Georgia, serif; font-size: 19px; font-weight: 400; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-exclamation-triangle" style="color: #E1B1BA;" aria-hidden="true"></i>
                    <span>Package Restriction Violation</span>
                </h5>
                <button type="button" class="btn-close btn-close-white close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="background: #FAF7F0; padding: 20px 24px;">
                <div style="background: #E3EAE4; color: #1F4A37; border: 1px solid rgba(80, 107, 91, 0.35); border-left: 4px solid #506B5B; border-radius: 8px; padding: 12px 14px; font-size: 14px; line-height: 1.5; display: flex; align-items: flex-start; gap: 10px;">
                    <i class="fas fa-info-circle" style="color: #506B5B; margin-top: 3px;" aria-hidden="true"></i>
                    <span>You cannot update these quantities because they exceed the package restrictions.</span>
                </div>
                <div id="restriction-message" style="margin-top: 14px; background: #FFFFFF; border: 1px solid #E4DEC9; border-radius: 10px; padding: 14px 16px; color: #303632; font-size: 14px; line-height: 1.55;"></div>
            </div>
            <div class="modal-footer" style="background: #FFFFFF; border-top: 1px solid #ECE7DC; padding: 14px 22px;">
                <button type="button" class="btn" data-dismiss="modal" data-bs-dismiss="modal" style="background: #506B5B; color: #FFFFFF; border: none; border-radius: 8px; padding: 9px 22px; font-size: 14px; font-weight: 600;">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<section class="coupon-main">
    <div class="container">
        <div class="coupon-inner">

            <div id="cart-toast-container" class="toast-container p-3">
                <div id="cart_session_toast" class="toast align-items-center border-0 v3-cart-toast {{ Session::has('error') ? 'v3-cart-toast--error' : '' }}" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body" id="cart_session_toast_body">
                            {{ Session::get('success') ?? Session::get('error') ?? '' }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
            <script>
                (function() {
                    var toastHideTimer = null;

                    window.showV3CartToast = function(message, isError) {
                        if (!message) return;
                        var toastContainer = document.getElementById('cart-toast-container');
                        var toastEl = document.getElementById('cart_session_toast');
                        var toastBody = document.getElementById('cart_session_toast_body');
                        if (!toastEl || !toastBody) return;

                        if (toastContainer && document.body && toastContainer.parentNode !== document.body) {
                            document.body.appendChild(toastContainer);
                        }

                        toastBody.textContent = message;
                        toastEl.classList.toggle('v3-cart-toast--error', !!isError);

                        if (window.bootstrap && bootstrap.Toast) {
                            var toast = bootstrap.Toast.getOrCreateInstance
                                ? bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 4000 })
                                : new bootstrap.Toast(toastEl, { delay: 4000 });
                            toast.show();
                        } else {
                            toastEl.classList.add('show');
                            if (toastHideTimer) clearTimeout(toastHideTimer);
                            toastHideTimer = setTimeout(function() {
                                toastEl.classList.remove('show');
                            }, 4000);
                        }
                    };

                    function initCartToast() {
                        var serverMsg = @json(Session::get('success') ?? Session::get('error'));
                        var serverIsError = @json(Session::has('error'));

                        if (serverMsg) {
                            try { sessionStorage.removeItem('v3_cart_toast'); } catch (e) {}
                            window.showV3CartToast(serverMsg, serverIsError);
                            return;
                        }

                        try {
                            var stored = sessionStorage.getItem('v3_cart_toast');
                            if (stored) {
                                sessionStorage.removeItem('v3_cart_toast');
                                var parsed = JSON.parse(stored);
                                if (parsed && parsed.message) {
                                    window.showV3CartToast(parsed.message, parsed.type === 'error');
                                }
                            }
                        } catch (e) {}
                    }

                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', initCartToast);
                    } else {
                        initCartToast();
                    }
                })();
            </script>

            <div class="coupon-wrapper d-none" id="qty-validation">
                <p class="text-center"></p>
            </div>

            <div class="entry-content">
                <div class="kt-woo-cart-form-wrap">
                    <div class="row">
                        <div class="col-lg-8">

                            <div class="cart-summary" style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 12px;">
                                <h2 style="margin: 0;">Cart Summary</h2>
                                <button type="button" class="button satay3" id="clear_cart_top" style="padding: 8px 16px; font-size: 13px;">Clear All Cart</button>
                            </div>
                            @php
                                // Check if there are any non-package items in the cart
                                $has_non_package_items = $cart->items->where('is_package', '!=', 1)->count() > 0;
                                $has_package_items = $cart->items->where('is_package', 1)->count() > 0;
                            @endphp
                            <table cellspacing="0">
                                <thead>
                                    <tr @if($has_package_items)style="text-align: center;" @endif>
                                        <th colspan="3" class="product-name" @if($has_package_items)style="text-align: left;" @endif>Product</th>
                                        <th class="product-price">Price @if($has_package_items) / Package Info @endif </th>
                                        <th class="product-quantity">Quantity</th>
                                        @if($has_non_package_items)
                                            <th class="product-subtotal">Subtotal</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $displayed_packages = [];
                                        $previous_package_id = null;
                                    @endphp
                                    @foreach ($cart->items as $item)

                                            <?php
                                    $product_detail =  $CartService->getProductDetailsByType($item->product_id,$item->product_type);
                                    $product_sale_price =  $CartService->getProductSalePrice($item->product_id);


                                    $is_package = isset($item->is_package) && !empty($item->is_package) && ($item->is_package == 1) ? 1 : 0;

                                    $package_product_price = 0;
                                    $package_name = '';
                                    $package_slug = '';
                                    $is_first_package_item = false;
                                    $show_package_separator = false;

                                    if($is_package == 1){
                                        $package_product_id = $item->package_product_id;
                                        $package = $CartService->getPackageProductDetails($package_product_id);

                                        $package_product_price = $package->product_price;
                                        $package_name = $package->product_title;
                                        $package_slug = $package->slug;
                                        
                                        // Check if this is the first item of this package
                                        if(!in_array($package_product_id, $displayed_packages)){
                                            $is_first_package_item = true;
                                            $displayed_packages[] = $package_product_id;
                                        }
                                        
                                        // Check if we need to show separator (different package than previous)
                                        if($previous_package_id && $previous_package_id != $package_product_id){
                                            $show_package_separator = true;
                                        }
                                        
                                        $previous_package_id = $package_product_id;
                                    } else {
                                        $previous_package_id = null; // Reset when we hit non-package item
                                    }

                                    ?>
                                    
                                    {{-- Package Separator --}}
                                    @if($show_package_separator)
                                        <tr class="package-separator">
                                            <td colspan="{{ $has_non_package_items ? 6 : 4 }}">
                                                <div class="v3-package-divider">
                                                    <span class="v3-package-divider-line"></span>
                                                    <span class="v3-package-divider-label">PACKAGE {{ max(2, count($displayed_packages)) }}</span>
                                                    <span class="v3-package-divider-line"></span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                    
                                    <tr data-product-id="{{ $item->product_id }}" 
                                        data-product-type="{{ $item->product_type }}" 
                                        data-is-test-print="{{ $item->is_test_print ?? '0' }}"
                                        @if($is_package == 1) class="package-item" @endif>
                                        <td class="product-remove">
                                            <a href="{{ route('remove-from-cart',['product_id'=>$item->id]) }}"
                                                onclick="return v3ConfirmLink(event, this, 'Remove Item', 'Are you sure you want to remove this item from your cart?', 'Remove')">×</a>
                                        </td>
                                        <td class="product-thumbnail">

                                            @php
                                            $image1 = '';
                                            $image2 = '';
                                            if(isset($product_detail->product_image)){
                                            $imageArray = explode(',', $product_detail->product_image);
                                            $image1 = $imageArray[0] ?? '';
                                            $image2 = $imageArray[1] ?? '';
                                            }
                                            $dypMeta = null;
                                            if (!in_array($item->product_type, ['gift_card', 'photo_for_sale', 'hand_craft']) && !empty($item->product_desc)) {
                                                $decodedDyp = json_decode($item->product_desc, true);
                                                if (is_array($decodedDyp) && isset($decodedDyp['fit_mode'])) {
                                                    $dypMeta = $decodedDyp;
                                                }
                                            }
                                            $dypCrop = ($dypMeta && ($dypMeta['fit_mode'] ?? '') === 'fill' && !empty($dypMeta['crop_rect']['width']) && !empty($dypMeta['crop_rect']['height']) && !empty($dypMeta['crop_rect']['sourceWidthPx']) && !empty($dypMeta['crop_rect']['sourceHeightPx']))
                                                ? $dypMeta['crop_rect']
                                                : null;
                                            @endphp


                                            <a href="javascript:void(0)" class="product-img">
                                                @if($dypCrop)
                                                    @php
                                                        $cw = (float) $dypCrop['width'];
                                                        $ch = (float) $dypCrop['height'];
                                                        $sw = (float) $dypCrop['sourceWidthPx'];
                                                        $sh = (float) $dypCrop['sourceHeightPx'];
                                                        $cx = (float) ($dypCrop['x'] ?? 0);
                                                        $cy = (float) ($dypCrop['y'] ?? 0);
                                                        $boxW = $cw >= $ch ? 72 : max(28, round(72 * ($cw / $ch)));
                                                        $boxH = $ch > $cw ? 72 : max(28, round(72 * ($ch / $cw)));
                                                        $imgWPct = ($sw / $cw) * 100;
                                                        $imgHPct = ($sh / $ch) * 100;
                                                        $imgLeftPct = -($cx / $cw) * 100;
                                                        $imgTopPct = -($cy / $ch) * 100;
                                                        $hasDypBorder = !empty($dypMeta['border_mm']) && (float) $dypMeta['border_mm'] > 0;
                                                        $cartImgUrl = $item->is_test_print == '1' ? asset($item->watermark_image) : getS3Img($item->selected_images, 'raw');
                                                    @endphp
                                                    <span style="display:inline-block;position:relative;overflow:hidden;width:{{ $boxW }}px;height:{{ $boxH }}px;background:#111;border-radius:3px;{{ $hasDypBorder ? 'border:2px solid #fff;box-shadow:0 0 0 1px #cbd5e1;' : '' }}">
                                                        <img src="{{ $cartImgUrl }}" data-src="{{ $item->is_test_print == '1' ? asset($item->watermark_image) : $item->selected_images }}" alt="" style="position:absolute;max-width:none;max-height:none;width:{{ number_format($imgWPct, 4, '.', '') }}%;height:{{ number_format($imgHPct, 4, '.', '') }}%;left:{{ number_format($imgLeftPct, 4, '.', '') }}%;top:{{ number_format($imgTopPct, 4, '.', '') }}%;object-fit:fill;">
                                                    </span>
                                                @else
                                                <img src="
                                            @if($item->product_type == 'gift_card')
                                                {{ asset($product_detail->product_image) }}
                                            @elseif($item->product_type == 'photo_for_sale')

                                                {{ asset($image1) }}

                                            @elseif($item->product_type == 'hand_craft')

                                                {{ asset($image1) }}

                                            @else
                                            {{-- @php
                                                dd(addWaterMark(asset($item->selected_images)));
                                            @endphp --}}

                                                 @if($item->is_test_print == '1')
                                                   {{-- {{ addWaterMark($item->selected_images) }} --}}
                                                  
                                                    {{ asset($item->watermark_image) }}
                                                   {{-- {{ asset($item->selected_images) }} --}}
                                                 @else
                                                 {{-- {{ asset($item->selected_images) }} --}}
                                                 {{-- {{ getS3Img($item->selected_images, 'medium') }} --}}
                                                 {{ getS3Img($item->selected_images, 'raw') }}
                                                 @endif
                                            @endif
                                        " data-src="
                                            @if($item->product_type == 'gift_card')
                                                {{ asset($product_detail->product_image) }}
                                            @elseif($item->product_type == 'photo_for_sale')

                                                {{ asset($image1) }}

                                            @elseif($item->product_type == 'hand_craft')

                                                {{ asset($image1) }}

                                            @else
                                            {{-- @php
                                                dd(addWaterMark(asset($item->selected_images)));
                                            @endphp --}}

                                                 @if($item->is_test_print == '1')
                                                   {{-- {{ addWaterMark($item->selected_images) }} --}}
                                                    {{ asset($item->watermark_image) }}
                                                   {{-- {{ asset($item->selected_images) }} --}}
                                                 @else
                                                 {{-- {{ asset($item->selected_images) }} --}}
                                                 {{ $item->selected_images }}
                                                 @endif
                                            @endif
                                        " alt="">
                                                @endif
                                            </a>
                                        </td>
                                        <td class="product-name">
                                            @php
                                            $photo_product_desc = '';
                                            $giftcard_product_desc = '';

                                            if($item->product_type == "photo_for_sale"){
                                            $photo_product_desc = json_decode($item->product_desc);
                                            }
                                            if($item->product_type == "gift_card"){
                                            $giftcard_product_desc = json_decode($item->product_desc);
                                            }

                                            @endphp
                                            <a href="#">
                                                @if($item->product_type == "gift_card")
                                                {{ $product_detail->product_title }}
                                                <p class="giftcard-message"><span class="gift-desc-heading">To:
                                                    </span><span>{{$giftcard_product_desc->reciept_email ?? ''}}</span><span
                                                        class="gift-desc-heading"> From: </span><span>
                                                        {{$giftcard_product_desc->from ?? ''}}</span><span
                                                        class="gift-desc-heading"> Message:
                                                    </span><span>{{$giftcard_product_desc->giftcard_msg ?? ''}}</span>
                                                </p>
                                                @elseif($item->product_type == "photo_for_sale")
                                                {{ $product_detail->product_title ?? '' }} -
                                                {{$photo_product_desc->photo_for_sale_size  ?? ''}},{{$photo_product_desc->photo_for_sale_type ?? ''}}

                                                @elseif($item->product_type == "hand_craft")

                                                {{ $product_detail->product_title ?? '' }}

                                                @else
                                                {{ $item->product->product_title ?? ''}}
                                                @endif
                                            </a>
                                            @if($dypMeta)
                                                <div style="font-size:11px;color:#64748b;margin-top:3px;">
                                                    @if(!empty($dypMeta['is_cropped']))
                                                        Cropped to Print Size
                                                    @elseif(($dypMeta['fit_mode'] ?? '') === 'fill')
                                                        Fill Print Area{{ !empty($dypMeta['fill_zoom']) && (float)$dypMeta['fill_zoom'] > 1.01 ? ' • ' . number_format((float)$dypMeta['fill_zoom'], 2) . 'x' : '' }}
                                                    @else
                                                        Fit Entire Photo
                                                    @endif
                                                    @if(!empty($dypMeta['border_mm']) && (float)$dypMeta['border_mm'] > 0)
                                                        • 4mm White Border
                                                    @endif
                                                </div>
                                            @endif

                                        </td>
                                        <td class="product-price">
                                            <span class="">

                                            @if($is_package != 1)
                                                @php
                                                    if ($item->product_type == "gift_card" || $item->product_type == "photo_for_sale" || $item->product_type == "hand_craft") {
                                                        $unitPrice = number_format($item->product_price, 2);
                                                    } elseif (isset($item->is_test_print) && ($item->is_test_print == '1')) {
                                                        $unitPrice = number_format($item->test_print_price, 2);
                                                    } else {
                                                        $unitPrice = isset($product_sale_price) && !empty($product_sale_price) 
                                                            ? number_format($product_sale_price, 2) 
                                                            : number_format($product_detail?->product_price ?? $item->product_price ?? 0, 2);
                                                    }
                                                @endphp
                                                <bdi><span>$</span>{{ $unitPrice }}</bdi>
                                            @else
                                                @if($is_first_package_item)
                                                    <div class="package-info">
                                                        <bdi>
                                                            <div class="package-name">{{$package_name}}</div>
                                                            <div class="package-price">${{number_format($package_product_price, 2)}}</div>
                                                        </bdi>
                                                    </div>
                                                @else
                                                    <div class="package-item-label">
                                                        <span class="package-item-text">Package Item</span>
                                                    </div>
                                                @endif
                                            @endif
                                            </span>
                                        </td>

                                        <td class="product-quantity">

                                            <input type="number" name="product_quantity[]" id="product_quantity"
                                            placeholder="0" value="{{ $item->quantity }}" data-row="{{ $item->id }}"
                                            data-product_type="{{ $item->product_type }}"
                                            data-product_id="{{ $item->product_id }}"
                                            data-is_test_print="{{ isset($item->is_test_print) && ($item->is_test_print == '1') ? $item->test_print_cat : '' }}"
                                            data-is_package="{{ $is_package }}"
                                            data-package_product_id="{{ $is_package == 1 ? $item->package_product_id : '' }}"
                                            data-category_id="{{ $product_detail->category_id ?? '' }}"
                                            data-package_slug="{{ $package_slug ?? '' }}"
                                            >
                                       
                                        </td>
                                       
                                        @if($has_non_package_items)

                                            <td class="product-subtotal">
                                                @if($is_package != 1)  
                                                    @php
                                                        if ($item->product_type == "gift_card" || $item->product_type == "photo_for_sale" || $item->product_type == "hand_craft") {
                                                            $lineSubtotal = number_format($item->quantity * $item->product_price, 2);
                                                        } elseif (isset($item->is_test_print) && ($item->is_test_print == '1')) {
                                                            $lineSubtotal = number_format($item->test_print_qty * $item->test_print_price, 2);
                                                        } else {
                                                            $lineSubtotal = isset($product_sale_price) && !empty($product_sale_price) 
                                                                ? number_format($item->quantity * $product_sale_price, 2) 
                                                                : number_format($item->quantity * ($product_detail?->product_price ?? $item->product_price ?? 0), 2);
                                                        }
                                                    @endphp
                                                    <span><bdi><span>$</span>{{ $lineSubtotal }}</bdi></span>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                    @endforeach

                                    <tr>
                                        <td colspan="{{ $has_non_package_items ? '6' : '4' }}" class="actions">

                                            <div class="cart-discounts-wrapper" style="margin: 20px 0 20px 0;">
                                                <div class="discount-toggle-item" style="margin-bottom: 15px;">
                                                    <a href="javascript:void(0)" class="toggle-discount-link" id="toggle-promo-btn" style="color: #354D40; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                                                        <i class="fas fa-tag"></i>
                                                        <span class="v3-desk-label">Have a promo code? Click here to enter</span>
                                                        <span class="v3-mob-label">Have a promo code?</span>
                                                        <i class="fas fa-chevron-down toggle-chevron" style="font-size: 11px; margin-left: 4px;"></i>
                                                    </a>
                                                    <div id="promo-code-box" style="display: none; margin-top: 10px;">
                                                        <div class="discount-input-group" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                                            <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="Coupon code" style="max-width: 220px; padding: 8px 12px; background: #FFFFFF; border: 1px solid #C8D2CB; color: #303632;">
                                                            <button type="button" class="button" id="apply_coupon" style="background-color: #506B5B; color: #fff; padding: 9px 18px; border: none; font-weight: 600; cursor: pointer;">Apply Coupon</button>
                                                        </div>
                                                        @if(Session::has('referral_code') && Session::has('coupon'))
                                                            <small style="display: block; color: #4F5852; margin-top: 6px; font-size: 12px;">
                                                                <i class="fas fa-info-circle"></i> Note: Promotional codes cannot be combined with an existing affiliate discount.
                                                            </small>
                                                        @endif
                                                        <span class="text-danger coupon-errors d-block mt-1" style="font-size: 13px;"></span>
                                                    </div>
                                                </div>

                                                @if($hasPhysicalItems && !Session::has('gift_card'))
                                                <div class="discount-toggle-item" style="margin-bottom: 15px;">
                                                    <a href="javascript:void(0)" class="toggle-discount-link" id="toggle-giftcard-btn" style="color: #354D40; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                                                        <i class="fas fa-gift"></i>
                                                        <span class="v3-desk-label">Have an eGift Card / Gift Card? Click here to enter</span>
                                                        <span class="v3-mob-label">Have an eGift / Gift Card?</span>
                                                        <i class="fas fa-chevron-down toggle-chevron" style="font-size: 11px; margin-left: 4px;"></i>
                                                    </a>
                                                    <div id="giftcard-code-box" style="display: none; margin-top: 10px;">
                                                        <div class="discount-input-group" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                                            <input type="text" name="gift_card_code" class="input-text" id="gift_card_code" value="" placeholder="Gift card code" style="max-width: 220px; padding: 8px 12px; background: #FFFFFF; border: 1px solid #C8D2CB; color: #303632;">
                                                            <button type="button" class="button" id="apply_gift_card" style="background-color: #506B5B; color: #fff; padding: 9px 18px; border: none; font-weight: 600; cursor: pointer;">Apply Gift Card</button>
                                                        </div>
                                                        <span class="text-danger giftcard-errors d-block mt-1" style="font-size: 13px;"></span>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>

                                            <div class="cart-action-buttons" style="margin-top: 25px; padding-top: 15px; border-top: 1px solid #E4DEC9;">
                                                <button type="button" class="button satay3" name="update_cart"
                                                    value="Update cart" id="update_cart">Update cart</button>
                                                <button type="button" class="button satay3" name="clear_cart"
                                                    value="Clear cart" id="clear_cart">Clear cart</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                        <div class="col-lg-4">
                            <div class="cart-collaterals">
                                <div class="cart_totals ">
                                    <h2>Order Summary</h2>
                                    @if($hasPhysicalItems)
                                    <div style="display: flex; align-items: center; gap: 12px; margin: 0 0 16px; padding: 12px 14px; background: #FFFFFF; border: 1px solid #E4DEC9; border-radius: 10px;">
                                        <span style="display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; flex: 0 0 36px; color: #526F60; background: #FAF7F0; border: 1px solid #E4DEC9; border-radius: 50%;">
                                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                        </span>
                                        <span style="min-width: 0; color: #555; line-height: 1.4;">
                                            <small style="display: block; color: #6c757d;">Shipping Destination</small>
                                            <strong style="display: block; color: #222;">{{ $cartCountry->name ?? 'Australia' }}</strong>
                                        </span>
                                        <a href="{{ route('shop-detail') }}" style="margin-left: auto; color: #526F60; font-size: 13px; font-weight: 600; text-decoration: none; white-space: nowrap;">
                                            Change
                                        </a>
                                    </div>
                                    @endif
                                </div>
                                <table cellspacing="0">
                                    <tbody>
                                        <tr class="cart-subtotal">
                                            <th>Subtotal</th>
                                            <td data-title="Subtotal">
                                                <span><bdi><span>$</span>{{ number_format($CartTotal['subtotal'],2) }}</bdi></span>
                                            </td>
                                        </tr>
                                        @if($hasPhysicalItems)
                                        <tr>
                                            <td colspan="2" style="padding: 8px 0 !important;">
                                                <div class="rad-btns-box">
                                                    @php
                                                        $order_type = 0;
                                                        if(Session::has('order_type')){
                                                            $order_type = Session::get('order_type');
                                                        }
                                                    @endphp
                                                    <div class="rad-btns">
                                                        <input type="radio" id="cart-shipping" name="order_type" class="orderType" value="0" @if($order_type == 0) checked @endif>
                                                        <label for="cart-shipping">Shipping</label>
                                                    </div>
                                                    <div class="rad-btns">
                                                       <input type="radio" id="cart-pickup" name="order_type" class="orderType" value="1" @if($order_type == 1) checked @endif>
                                                        <label for="cart-pickup">Pickup</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endif

                                        @if(Auth::check() && !empty(Auth::user()) && Auth::user()->role == 'affiliate' && $affiliate_sales->total_shutter_points >= 500)
                                        <tr class="cart-shutter-point">
                                            <th>Shutter Points</th>
                                            <td data-title="Shutter Points" >
                                                <span class="woocommerce-Price-amount amount"><span
                                                        class="woocommerce-Price-currencySymbol"></span>
                                                    {{ $affiliate_sales->total_shutter_points }} (${{ $affiliate_sales->total_commission }})                                             
                                                </span>
                                            </td>
                                        </tr>   
                                        <tr>
                                            <td colspan="2">
                                                <div class="rad-btns-box">
                                                    @php
                                                        $shutter_point = '0';
                                                        if(Session::has('shutter_point')){
                                                            $shutter_point = Session::get('shutter_point');
                                                        }
                                                    @endphp
                                                    <div class="rad-btns">
                                                        <input type="radio" id="point-use-no" name="shutter_point" class="shutterPoint" value="0" @if($shutter_point == '0') checked @endif>
                                                        <label for="c-shipping">No Points</label>
                                                    </div>
                                                    <div class="rad-btns">
                                                       <input type="radio" id="point-use" name="shutter_point" class="shutterPoint" value="1" @if($shutter_point == '1') checked @endif>
                                                        <label for="c-pickup">Use Points</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endif

                                        @if(Session::has('coupon'))
                                        <tr class="cart-discount coupon-eofy-discount">
                                            <th style="color: #354D40 !important; font-weight: 600; padding: 6px 0; vertical-align: middle;">
                                                Coupon: {{ is_array($CartTotal['coupon_code'] ?? null) ? ($CartTotal['coupon_code']['code'] ?? '') : ($CartTotal['coupon_code'] ?? '') }} discount
                                            </th>
                                            <td data-title="Coupon discount" style="white-space: nowrap !important; text-align: right; vertical-align: middle; padding: 6px 0;">
                                                <span style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 8px; white-space: nowrap; color: #354D40 !important; font-weight: 600;">
                                                    <span>-${{ number_format($CartTotal['coupon_discount'], 2) }}</span>
                                                    <a class="reset-coupon" href="{{ route('reset-coupon') }}" onclick="return v3ConfirmLink(event, this, 'Remove Discount', 'Are you sure you want to remove this discount?', 'Remove')" title="Remove Discount" style="margin: 0; display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px; font-size: 11px; line-height: 1; color: #ef4444; border: 1px solid #ef4444; border-radius: 50%; text-decoration: none;">×</a>
                                                </span>
                                            </td>
                                        </tr>
                                        @endif

                                        @if(Auth::check() && !empty(Auth::user()) && Auth::user()->role == 'affiliate' && !empty($affiliate_sales) && $affiliate_sales->total_shutter_points >= 500 && (Session::get('shutter_point') == '1' || (isset($cart) && $cart->shutter_point == '1')))
                                        <tr class="cart-discount shutter-point-discount">
                                            <th style="color: #354D40 !important; font-weight: 600; padding: 6px 0; vertical-align: middle;">
                                                Shutter Points: -{{ $affiliate_sales->total_shutter_points }} (${{ $affiliate_sales->total_commission }})
                                            </th>
                                            <td data-title="Shutter Points discount" style="white-space: nowrap !important; text-align: right; vertical-align: middle; padding: 6px 0;">
                                                <span style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 8px; white-space: nowrap; color: #354D40 !important; font-weight: 600;">
                                                    <span>-${{ number_format($affiliate_sales->total_commission, 2) }}</span>
                                                </span>
                                            </td>
                                        </tr>
                                        @endif

                                        @if(Session::has('gift_card') && !empty($CartTotal['gift_card_code']))
                                        <tr class="cart-discount gift-card-discount">
                                            <th style="color: #354D40 !important; font-weight: 600; padding: 6px 0; vertical-align: middle;">Gift Card: {{ $CartTotal['gift_card_code'] }}</th>
                                            <td data-title="Gift Card" style="white-space: nowrap !important; text-align: right; vertical-align: middle; padding: 6px 0;">
                                                <span style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 8px; white-space: nowrap; color: #354D40 !important; font-weight: 600;">
                                                    <span>-${{ number_format($CartTotal['gift_card_discount'], 2) }}</span>
                                                    <a class="reset-coupon" href="{{ route('reset-gift-card') }}" onclick="return v3ConfirmLink(event, this, 'Remove Gift Card', 'Are you sure you want to remove this gift card?', 'Remove')" title="Remove Gift Card" style="margin: 0; display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px; font-size: 11px; line-height: 1; color: #ef4444; border: 1px solid #ef4444; border-radius: 50%; text-decoration: none;">×</a>
                                                </span>
                                            </td>
                                        </tr>
                                        @endif


                                        @if($hasPhysicalItems && $shipping->status == "1")
                                        <tr class="shipping-section">
                                            <td colspan="2">
                                                <!-- Category-wise Shipping Calculator -->
                                                <div id="category-shipping-options">
                                                    <div class="shipping-loading">Calculating shipping options...</div>
                                                </div>
                                                
                                                <!-- Total Shipping Cost -->
                                                {{-- <div id="total-shipping-cost" style="display: none;">
                                                    <strong>Total Shipping: <span id="total-shipping-amount">${{ number_format($CartTotal['shippingCharge'],2) }}</span></strong>
                                                </div> --}}
                                            </td>
                                        </tr>
                                        @endif
                                        
                                        @if($hasPhysicalItems)
                                        <!-- Shipping Cost Row -->
                                        <tr class="shipping-cost-row" id="shipping-cost-row" style="display: none;">
                                            <th>Shipping</th>
                                            <td data-title="Shipping">
                                                <span id="shipping-cost">$0.00</span>
                                            </td>
                                        </tr>
                                        @else
                                        <!-- Gift Card Free Shipping Row -->
                                        <tr class="shipping-cost-row" id="shipping-cost-row">
                                            <th>Shipping</th>
                                            <td data-title="Shipping">
                                                <span id="shipping-cost" style="font-weight: 500;">Free ($0.00)</span>
                                            </td>
                                        </tr>
                                        @endif
                                        
                                        <tr class="order-total">
                                            <th>Total</th>
                                            <td data-title="Total">
                                                
                                                <strong><span class="cart-total" id="cart-total" data-subtotal="{{ $CartTotal['subtotal'] }}"><bdi><span>$</span>{{ number_format($CartTotal['total'],2) }}</bdi></span></strong>
                                                {{-- <small class="includes_tax">(includes
                                            <span><span>$</span>0.03</span>
                                            GST)</small> --}}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="v3-mobile-checkout-bar">
                                    <div class="wc-proceed-to-checkout">
                                        <a href="{{ route('checkout') }}" class="checkout-button button alt wc-forward @if($hasPhysicalItems) is-disabled @endif" @if($hasPhysicalItems) aria-disabled="true" style="pointer-events:none;opacity:0.55;cursor:not-allowed;" @endif>
                                            Proceed to checkout</a>
                                        @if($hasPhysicalItems)
                                        <p class="checkout-wait-msg" style="margin:8px 0 0;color:#b45309;font-size:13px;">Please wait until shipping options finish loading.</p>
                                        @endif
                                    </div>
                                    <div class="shopping_btn_cstm">
                                        <a href="{{ $hasPhysicalItems ? url('shop') : route('gift-card') }}" class="shop_cont_button">Continue Shopping →</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
</section>

<style>
  #ImgViewer .modal-dialog {
    width: auto !important;
    max-width: min(92vw, 860px) !important;
    margin: 0 auto !important;
    padding: 16px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-height: 100dvh !important;
  }
  #ImgViewer .modal-content {
    width: fit-content !important;
    max-width: 100% !important;
    margin: 0 auto;
    background: #161616;
    border: 1px solid #363636;
    border-radius: 8px;
    position: relative;
    overflow: hidden;
  }
  #ImgViewer .modal-header {
    position: static !important;
    top: auto !important;
    right: auto !important;
    border: 0 !important;
    padding: 0 !important;
    min-height: 0 !important;
  }
  #ImgViewer .modal-header button#modal-close {
    position: absolute !important;
    top: 12px !important;
    right: 12px !important;
    z-index: 20 !important;
    width: 32px !important;
    height: 32px !important;
    border-radius: 50% !important;
    background: #506B5B !important;
    color: #FFFFFF !important;
    border: 2px solid #FFFFFF !important;
    opacity: 1 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 20px !important;
    font-weight: 700 !important;
    line-height: 1 !important;
    text-align: center;
    padding: 0 !important;
    margin: 0 !important;
    text-shadow: none;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.55);
  }
  #ImgViewer .modal-body {
    padding: 10px;
    text-align: center;
    background: #0d0d0d;
    border-radius: 6px;
  }
  #ImgViewer #modal-img {
    max-width: 100% !important;
    max-height: 76dvh !important;
    width: auto !important;
    height: auto !important;
    object-fit: contain;
    display: block;
    margin: 0 auto;
    border-radius: 4px;
  }
</style>
<div id="ImgViewer" class="modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" id="modal-close">&times;</button>
                {{-- <h4 class="modal-title">Modal Header</h4> --}}
            </div>
            <div class="modal-body">
                <img src="" alt="image" id="modal-img">
            </div>
            {{-- <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div> --}}
        </div>

    </div>
</div>


<!-- V3 Cart Confirmation Modal -->
<div class="modal fade" id="v3CartConfirmModal" tabindex="-1" aria-hidden="true" style="z-index: 9999999;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content" style="border: 1px solid #E4DEC9; border-radius: 14px; overflow: hidden; background: #FAF7F0; box-shadow: 0 24px 60px rgba(20, 26, 22, 0.35); font-family: 'Figtree', 'DM Sans', sans-serif;">
            <div class="modal-header" style="background: #506B5B; color: #FFFFFF; border-bottom: 3px solid #E1B1BA; padding: 14px 20px;">
                <h5 class="modal-title" id="v3CartConfirmTitle" style="margin: 0; color: #FFFFFF; font-family: 'Marcellus', Georgia, serif; font-size: 19px; font-weight: 400;">Confirm Action</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 22px 24px; background: #FAF7F0;">
                <p id="v3CartConfirmMessage" style="margin: 0; color: #303632; font-size: 15.5px; line-height: 1.6;"></p>
            </div>
            <div class="modal-footer" style="padding: 14px 22px; background: #FFFFFF; border-top: 1px solid #ECE7DC; gap: 10px;">
                <button type="button" class="btn" data-bs-dismiss="modal" style="background: #FAF7F0; color: #303632; border: 1px solid #C8D2CB; border-radius: 6px; padding: 8px 18px; font-size: 14px; font-weight: 600;">Cancel</button>
                <button type="button" class="btn" id="v3CartConfirmBtn" style="background: #506B5B; color: #FFFFFF; border: 1px solid #506B5B; border-radius: 6px; padding: 8px 18px; font-size: 14px; font-weight: 600;">Confirm</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $("#toggle-promo-btn").on('click', function (e) {
        e.preventDefault();
        $("#promo-code-box").slideToggle(200);
        $(this).find('.toggle-chevron').toggleClass('fa-chevron-down fa-chevron-up');
    });

    $("#toggle-giftcard-btn").on('click', function (e) {
        e.preventDefault();
        $("#giftcard-code-box").slideToggle(200);
        $(this).find('.toggle-chevron').toggleClass('fa-chevron-down fa-chevron-up');
    });

    $("#apply_coupon").on('click', function () {
        $("#coupon_code").removeClass('validator');
        $(".coupon-errors").html('');
        if (!$("#coupon_code").val()) {
            $("#coupon_code").addClass('validator');
        } else {
            var couponCode = $("#coupon_code").val();
            console.log(couponCode);
            $.post("{{ route('apply-coupon') }}", {
                    coupon_code: couponCode,
                    "_token": "{{ csrf_token() }}"
                },
                function (res) {

                    if (res.success === false) {
                        $("#coupon_code").addClass('validator');
                        $(".coupon-errors").html(res.message);
                    } else {
                        location.reload();
                    }
                });
        }
    })

    $("#apply_gift_card").on('click', function () {
        $("#gift_card_code").removeClass('validator');
        $(".giftcard-errors").html('');
        if (!$("#gift_card_code").val()) {
            $("#gift_card_code").addClass('validator');
        } else {
            var giftCardCode = $("#gift_card_code").val();
            $.post("{{ route('apply-gift-card') }}", {
                    gift_card_code: giftCardCode,
                    "_token": "{{ csrf_token() }}"
                },
                function (res) {
                    if (res.success === false) {
                        $("#gift_card_code").addClass('validator');
                        $(".giftcard-errors").html(res.message);
                    } else {
                        location.reload();
                    }
                });
        }
    });
</script>

@if($hasPhysicalItems)
<!-- Include category-wise shipping calculator script -->
<script src="{{ asset('js/category-shipping.js') }}"></script>
@endif

<script>
    $(document).ready(function () {
    
    function updateShippingAndTotal(orderType) {
        var shutterPoint = $("input[name='shutter_point']:checked").val(); // Get selected value

        let baseSubtotal = parseFloat("{{ $CartTotal['subtotal'] }}"); // Base subtotal without shipping
        let currentShippingCost = parseFloat($('#shipping-cost').text().replace('$', '') || 0);

        console.log('=== UPDATE SHIPPING AND TOTAL ===');
        console.log('baseSubtotal', baseSubtotal);
        console.log('currentShippingCost', currentShippingCost);

        @if(Auth::check() && !empty(Auth::user()) &&  Auth::user()->role == 'affiliate')
          let commission = parseFloat("{{$affiliate_sales->total_commission}}");
        @else
          let commission = 0;
        @endif  

        @if(Auth::check() && !empty(Auth::user()) && Auth::user()->role == 'affiliate' && $affiliate_sales->total_shutter_points >= 500)
           if($("input[name='shutter_point']:checked").val() === '1')
           {
            baseSubtotal = baseSubtotal - commission;
           }
        @endif

        if (orderType == 1) { 
            $(".shipping-section").hide(); // Hide shipping section
            $(".cart-total").html(`<bdi><span>$</span>${(baseSubtotal).toFixed(2)}</bdi>`);
            console.log('Pickup selected - total without shipping:', baseSubtotal);
            
            // Sync category shipping calculator with the new total
            if (window.categoryShippingCalculator) {
                window.categoryShippingCalculator.syncWithExternalTotal();
                window.categoryShippingCalculator.setShippingReady(true);
            }
        } else {
            $(".shipping-section").show(); // Show shipping section
            // Use the category shipping calculator's total if available
            if (window.categoryShippingCalculator && window.categoryShippingCalculator.currentTotal) {
                $(".cart-total").html(`<bdi><span>$</span>${window.categoryShippingCalculator.currentTotal.toFixed(2)}</bdi>`);
                console.log('Shipping selected - using category shipping total:', window.categoryShippingCalculator.currentTotal);
            } else {
                $(".cart-total").html(`<bdi><span>$</span>${(baseSubtotal + currentShippingCost).toFixed(2)}</bdi>`);
                console.log('Shipping selected - fallback total with shipping:', baseSubtotal + currentShippingCost);
            }
            
            // Sync category shipping calculator with the new total
            if (window.categoryShippingCalculator) {
                window.categoryShippingCalculator.syncWithExternalTotal();
                window.categoryShippingCalculator.syncCheckoutButtonState();
            }
        }
        console.log('=== END UPDATE SHIPPING AND TOTAL ===');
    }

    @if($hasPhysicalItems)
    let orderType = {{$order_type}}; 
    updateShippingAndTotal(orderType);

    $(document).on('click', '.checkout-button', function (e) {
        const calc = window.categoryShippingCalculator;
        if (calc && !calc.canProceedToCheckout()) {
            e.preventDefault();
            if (typeof window.showV3Notice === 'function') {
                window.showV3Notice('Please Wait', 'Please wait until shipping options finish loading before checkout.', 'OK');
            } else {
                alert('Please wait until shipping options finish loading before checkout.');
            }
            return false;
        }
    });
    @endif


    $(".orderType").change(function () {
        let orderType = $("input[name='order_type']:checked").val(); // Get selected value
        
        $.ajax({
            url: "{{route('order-type')}}",  // Your Laravel route
            type: "POST",
            data: {
                order_type: orderType,
                _token: "{{ csrf_token() }}", 
            },
            success: function (response) {
                // If pickup is selected, clear shipping selection
                if (orderType == 1) {
                    // Clear shipping selection from server
                    if (window.categoryShippingCalculator) {
                        // Clear shipping session
                        $.ajax({
                            url: '/cart-shipping/clear-shipping-selection',
                            method: 'POST',
                            data: {
                                '_token': $('meta[name="csrf-token"]').attr('content')
                            }
                        });
                        window.categoryShippingCalculator.setShippingReady(true);
                    }
                } else if (window.categoryShippingCalculator) {
                    window.categoryShippingCalculator.restoreShippingSession();
                }
                
                updateShippingAndTotal(response.order_type);
            },
            error: function (xhr, status, error) {
                console.error("Error:", error);
            }
        });
    });

    @if(Auth::check() && !empty(Auth::user()) && Auth::user()->role == 'affiliate' && $affiliate_sales->total_shutter_points >= 500)
        $(".shutterPoint").change(function () {
            let shutterPoint = $("input[name='shutter_point']:checked").val(); // Get selected value
            
            $.ajax({
                url: "{{route('shutter-point')}}",  // Your Laravel route
                type: "POST",
                data: {
                    shutter_point: shutterPoint,
                    _token: "{{ csrf_token() }}", 
                },
                success: function (response) {
                    location.reload();
                },
                error: function (xhr, status, error) {
                    console.error("Error:", error);
                }
            });
        });
    @endif





});



</script>

<script>
    $(document).ready(function () {
        $(".calculat-shipping").click(function () {
            $(".calculate-shipping").slideToggle();
        });
    });

</script>
<script>
    $(document).ready(function () {
        $('#country').select2({
            placeholder: 'Select products',
            allowClear: true
        });
        $('#state').select2({
            placeholder: 'Select products',
            allowClear: true
        });

    });

</script>

<script>
function checkPackageValidationForCart(callback){
    // Use cart data that's already available on the page
    @php
        $cartItemsData = [];
        if($cart && $cart->items) {
            foreach($cart->items as $item) {
                $cartItemsData[] = [
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'is_package' => $item->is_package ?? 0,
                    'package_product_id' => $item->package_product_id ?? null,
                    'category_id' => $item->product->category_id ?? null,
                    'product_type' => $item->product_type ?? null
                ];
            }
        }
    @endphp
    var currentCartItems = @json($cartItemsData);
    
    // Load wedding packages JSON
    $.get("{{ route('wedding-packages-json') }}", function(packages) {
        // Get items being updated in cart
        let updatedCartItems = [];
        let hasPackageItems = false;
        let packageSlug = '';
        
        $("input[name='product_quantity[]']").each(function() {
            let quantity = $(this).val();
            if (quantity > 0) {
                let is_package = $(this).data('is_package') || 0;
                let package_product_id = $(this).data('package_product_id') || null;
                let category_id = $(this).data('category_id') || null;
                let package_slug = $(this).data('package_slug') || '';
                
                console.log('Input data:', {
                    product_id: $(this).data('product_id'),
                    quantity: quantity,
                    is_package: is_package,
                    package_product_id: package_product_id,
                    category_id: category_id,
                    package_slug: package_slug
                });
                
                if (is_package == 1) {
                    hasPackageItems = true;
                    packageSlug = package_slug;
                }
                
                updatedCartItems.push({
                    product_id: $(this).data('product_id'),
                    quantity: parseFloat(quantity),
                    is_package: is_package,
                    package_product_id: package_product_id,
                    category_id: category_id,
                    package_slug: package_slug
                });
            }
        });

        console.log('updatedCartItems',updatedCartItems);
        console.log('hasPackageItems',hasPackageItems);
        console.log('packageSlug',packageSlug);

        
        if (hasPackageItems) {
            // Group items by package_slug
            var packageGroups = {};
            
            updatedCartItems.forEach(function(item) {
                if (item.is_package == 1 && item.package_slug) {
                    if (!packageGroups[item.package_slug]) {
                        packageGroups[item.package_slug] = {
                            package_slug: item.package_slug,
                            typeCounts: {} // Dynamic type counting
                        };
                    }
                    
                    // Find the package to get type mapping
                    var package = packages.packages.find(p => p.slug === item.package_slug);
                    if (package && package.frames) {
                        // Find the frame type for this category_id
                        var frame = package.frames.find(f => f.category_id == item.category_id);
                        if (frame && frame.type) {
                            var typeKey = frame.type.toLowerCase().replace(/\s+/g, '_');
                            
                            if (!packageGroups[item.package_slug].typeCounts[typeKey]) {
                                packageGroups[item.package_slug].typeCounts[typeKey] = 0;
                            }
                            
                            packageGroups[item.package_slug].typeCounts[typeKey] += parseInt(item.quantity);
                        }
                    }
                }
            });
            
            console.log('packageGroups', packageGroups);
            
            // Validate each package separately
            var allViolations = [];
            
            for (var currentPackageSlug in packageGroups) {
                var packageGroup = packageGroups[currentPackageSlug];
                console.log('Validating package:', currentPackageSlug, packageGroup);
                
                // Find package by slug
                var package = packages.packages.find(p => p.slug === currentPackageSlug);
                console.log('Found package:', package);
                
                if (package && package.restrictions) {
                    var restrictions = package.restrictions;
                    var violations = [];
                    
                    console.log('Restrictions:', restrictions);
                    
                    // Dynamic validation based on JSON restrictions
                    for (var restrictionType in restrictions) {
                        var restriction = restrictions[restrictionType];
                        var typeKey = restrictionType; // e.g., "photo_prints", "canvas_prints"
                        var currentCount = packageGroup.typeCounts[typeKey] || 0;
                        var limit = restriction.total_limit;
                        
                        console.log(`${typeKey}: count=${currentCount}, limit=${limit}`);
                        
                        if (currentCount > limit) {
                            var typeDisplayName = typeKey.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                            var violation = `${typeDisplayName} limit exceeded. You are trying to set ${currentCount} ${typeDisplayName.toLowerCase()}, but the limit is ${limit}.`;
                            violations.push(violation);
                        }
                    }
                    
                    if (violations.length > 0) {
                        allViolations.push({
                            packageName: package.name,
                            violations: violations
                        });
                    }
                }
            }
            
            if (allViolations.length > 0) {
                var message = '';
                
                allViolations.forEach(function(packageViolation) {
                    message += `
                        <div class="package-violation" style="background-color: #f8f9fa; padding: 15px; border-radius: 0; margin-bottom: 15px;">
                            <h6 class="text-danger mb-3" style="font-weight: bold;">
                                <i class="fas fa-gift"></i> ${packageViolation.packageName}
                            </h6>
                            <div class="violations-list">
                                <ul class="list-unstyled mb-0">
                    `;
                    
                    packageViolation.violations.forEach(function(violation) {
                        message += `<li class="mb-2" style="color: #6c757d; font-size: 14px;"><i class="fas fa-times-circle text-danger"></i> ${violation}</li>`;
                    });
                    
                    message += `
                                </ul>
                            </div>
                        </div>
                    `;
                });
                
                // Show modal with violation message
                $('#restriction-message').html(message);
                $('#packageRestrictionModal').modal('show');
                
                // Ensure close button works
                $('#packageRestrictionModal .close, #packageRestrictionModal [data-dismiss="modal"]').off('click').on('click', function() {
                    $('#packageRestrictionModal').modal('hide');
                });
                
                callback(false); // Prevent updating cart
                return;
            } else {
                callback(true); // Allow updating cart
                return;
            }
        }
        
        callback(true); // No package items or no restrictions, allow
    }).fail(function() {
        callback(true); // Allow if JSON fails to load
    });
}

    $(document).ready(function () {
        $("#update_cart").on('click', function () {
            $('#qty-validation').addClass('d-none');
            
            // Check package validation first
            checkPackageValidationForCart(function(isValid) {
                if (!isValid) {
                    return false; // Stop if validation fails
                }
                
                // Proceed with cart update
                var data = [];
                $("input[name='product_quantity[]']").each(function (i, v) {
                    if ($(v).val() > 0) {
                        data.push({
                            'quantity': $(v).val(),
                            'rowId': $(v).data('row'),
                            'product_type': $(v).data('product_type'),
                            'product_id': $(v).data('product_id'),
                            'is_test_print': $(v).data('is_test_print')
                        })

                    } else {
                        $(this).addClass('validator');
                        $('#qty-validation').removeClass('d-none');
                        $('#qty-validation p').text('Please enter quantity equal to or more then 1.');
                        return false;
                    }

                });
                $.post("{{ route('update-cart') }}", {
                        data: data,
                        "_token": "{{ csrf_token() }}"
                    },
                    function (data, status) {
                        if (data.error == true) {
                            console.log(data.message);
                            $('#qty-validation').removeClass('d-none');
                            $('#qty-validation p').text(data.message);
                            return false;
                        } else {
                            try {
                                sessionStorage.setItem('v3_cart_toast', JSON.stringify({
                                    type: 'success',
                                    message: data.message || 'Cart updated successfully.'
                                }));
                            } catch (e) {}
                            location.reload();
                        }
                    });
            });
        });

        window.v3ConfirmAction = function (title, message, confirmLabel, onConfirm) {
            var modalEl = document.getElementById('v3CartConfirmModal');
            var titleEl = document.getElementById('v3CartConfirmTitle');
            var msgEl = document.getElementById('v3CartConfirmMessage');
            var btnEl = document.getElementById('v3CartConfirmBtn');
            if (!modalEl || !btnEl) {
                if (confirm(message) && typeof onConfirm === 'function') onConfirm();
                return;
            }
            if (titleEl) titleEl.textContent = title || 'Confirm Action';
            if (msgEl) msgEl.textContent = message || 'Are you sure?';
            btnEl.textContent = confirmLabel || 'Confirm';
            btnEl.onclick = function () {
                if (window.bootstrap && bootstrap.Modal) {
                    var inst = bootstrap.Modal.getInstance && bootstrap.Modal.getInstance(modalEl);
                    if (inst) inst.hide();
                } else if (typeof $ !== 'undefined' && $(modalEl).modal) {
                    $(modalEl).modal('hide');
                }
                if (typeof onConfirm === 'function') onConfirm();
            };
            if (window.bootstrap && bootstrap.Modal) {
                var inst = (bootstrap.Modal.getInstance && bootstrap.Modal.getInstance(modalEl)) || new bootstrap.Modal(modalEl);
                inst.show();
            } else if (typeof $ !== 'undefined' && $(modalEl).modal) {
                $(modalEl).modal('show');
            }
        };

        window.v3ConfirmLink = function (e, linkEl, title, message, confirmLabel) {
            if (e && e.preventDefault) e.preventDefault();
            var href = linkEl && linkEl.getAttribute('href');
            window.v3ConfirmAction(title, message, confirmLabel, function () {
                if (href) window.location.href = href;
            });
            return false;
        };

        $("#clear_cart, #clear_cart_top").on('click', function () {
            v3ConfirmAction('Clear Cart', 'Are you sure you want to clear your cart?', 'Clear Cart', function () {
                $('#qty-validation').addClass('d-none');

                $.post("{{ route('clear-cart') }}", {
                        "_token": "{{ csrf_token() }}"
                    },
                    function (data, status) {
                        if (data && data.error === true) {
                            $('#qty-validation').removeClass('d-none');
                            $('#qty-validation p').text(data.message);
                            return false;
                        } else {
                            try {
                                sessionStorage.setItem('v3_cart_toast', JSON.stringify({
                                    type: 'success',
                                    message: (data && data.message) || 'Cart is cleared.'
                                }));
                            } catch (e) {}
                            location.reload();
                        }
                    });
            });
        });

        $(".product-img").on('click', function () {
            var $img = $(this).find('img').first();
            $("#modal-img").attr('src', $img.attr('data-src') || $img.attr('src') || '');
            $("#ImgViewer").modal('show');
        });

        $("#modal-close").on('click', function () {
            $("#ImgViewer").modal('hide');
        })
         });
 </script>

<link rel="stylesheet" href="{{ asset('css/package-cart.css') }}?v=3">

@if(isset($cart) && $cart && !$cart->items->isEmpty())
@php
    $dlCartItems = [];
    foreach ($cart->items as $cItem) {
        $cDetail = null;
        if (in_array($cItem->product_type, ['gift_card', 'photo_for_sale', 'hand_craft'], true)) {
            $cDetail = app(\App\Services\CartService::class)->getProductDetailsByType($cItem->product_id, $cItem->product_type);
        }
        $cTitle = $cDetail->product_title ?? ($cItem->product->product_title ?? ('Product #' . $cItem->product_id));
        $cQty = max(1, (int) ($cItem->is_test_print == '1' ? ($cItem->test_print_qty ?? $cItem->quantity) : $cItem->quantity));
        if (in_array($cItem->product_type, ['gift_card', 'photo_for_sale', 'hand_craft'], true)) {
            $cPrice = (float) ($cItem->product_price ?? 0);
        } elseif ($cItem->is_test_print == '1') {
            $cPrice = (float) ($cItem->test_print_price ?? 0);
        } else {
            $cPrice = (float) ($cItem->product->product_sale_price ?: ($cItem->product->product_price ?? 0));
        }
        $dlCartItems[] = [
            'item_id' => (string) $cItem->product_id,
            'item_name' => (string) $cTitle,
            'price' => round($cPrice, 2),
            'quantity' => $cQty,
        ];
    }
    $dlCartValue = round((float) ($CartTotal['total'] ?? $CartTotal['subtotal'] ?? 0), 2);
@endphp
<script>
    if (typeof window.dypPushEcommerce === 'function') {
        window.dypPushEcommerce('view_cart', {
            currency: 'AUD',
            value: @json($dlCartValue),
            items: @json($dlCartItems)
        });
    }
</script>
@endif
@endsection
