@extends('front-end.layout.main')
@section('styles')
<style>
    :root {
        --v3-eucalyptus: #506B5B;
        --v3-deep-eucalyptus: #354D40;
        --v3-warm-ivory: #FAF7F0;
        --v3-pale-eucalyptus: #E3EAE4;
        --v3-dusty-pink: #E1B1BA;
        --v3-charcoal: #303632;
    }

    body,
    .main-page {
        background-color: #FFFFFF !important;
        color: var(--v3-charcoal) !important;
    }

    .envira-gallery {
        background-color: #FFFFFF !important;
        color: var(--v3-charcoal) !important;
        padding-top: 16px !important;
        padding-bottom: 48px !important;
        min-height: calc(100vh - 120px);
    }

    .envira-gallery>.container {
        width: 100% !important;
        max-width: 1600px !important;
        margin: 0 auto !important;
        padding: 0 clamp(24px, 5vw, 96px) !important;
    }

    @media (max-width: 767px) {
        .envira-gallery>.container {
            padding: 0 18px !important;
        }
    }

    .envira-gallery .coupon-wrapper {
        background-color: var(--v3-pale-eucalyptus) !important;
        color: #1F4A37 !important;
        border: 1px solid rgba(80, 107, 91, 0.35) !important;
        border-radius: 8px !important;
    }

    /* Uploaded Photo Cards */
    .decoding {
        display: grid !important;
        grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        gap: 16px !important;
        padding: 10px 6px 14px 0 !important;
    }

    @media (max-width: 1199px) {
        .decoding {
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        }
    }

    @media (max-width: 767px) {
        .decoding {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }
    }

    .decoding-wrapper.selected-images {
        max-width: 100% !important;
        width: 100% !important;
        margin-bottom: 0 !important;
        background-color: var(--v3-warm-ivory) !important;
        border: 1px solid #E4DEC9 !important;
        border-radius: 12px !important;
        padding: 10px !important;
        box-shadow: 0 8px 22px rgba(48, 54, 50, 0.08) !important;
        overflow: hidden !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .decoding-wrapper.selected-images:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(48, 54, 50, 0.12) !important;
        border-color: rgba(80, 107, 91, 0.45) !important;
    }

    .decoding-wrapper.selected-images .product-img {
        display: block !important;
        width: 100% !important;
    }

    .decoding-wrapper.selected-images .main_check_img {
        width: 100% !important;
        height: 150px !important;
        object-fit: contain !important;
        background-color: #FFFFFF !important;
        border-radius: 8px !important;
        display: block !important;
    }

    .decoding-wrapper.selected-images .common_check {
        position: absolute !important;
        top: 4px !important;
        right: 4px !important;
        width: 21px !important;
        height: 21px !important;
        border-radius: 5px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer !important;
        z-index: 5 !important;
        box-shadow: 0 2px 8px rgba(48, 54, 50, 0.16) !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease !important;
    }

    .decoding-wrapper.selected-images .common_check.unchecked-img {
        background: rgba(255, 255, 255, 0.94) !important;
        border: 2px solid var(--v3-eucalyptus) !important;
        color: transparent !important;
    }

    .decoding-wrapper.selected-images .common_check.unchecked-img:hover {
        background: var(--v3-pale-eucalyptus) !important;
        transform: scale(1.05);
    }

    .decoding-wrapper.selected-images .common_check.checked-img {
        background: var(--v3-eucalyptus) !important;
        border: 2px solid var(--v3-eucalyptus) !important;
        color: #FFFFFF !important;
        font-size: 11px !important;
    }

    .decoding-wrapper.selected-images .common_check.checked-img:hover {
        background: var(--v3-deep-eucalyptus) !important;
        border-color: var(--v3-deep-eucalyptus) !important;
    }

    .decoding-wrapper.selected-images .common_check.d-none {
        display: none !important;
    }

    .decoding-wrapper.selected-images .title_image_p {
        position: absolute !important;
        left: 10px !important;
        right: 10px !important;
        bottom: 10px !important;
        width: auto !important;
        height: auto !important;
        margin: 0 !important;
        padding: 5px 8px !important;
        background: rgba(48, 54, 50, 0.86) !important;
        color: #FFFFFF !important;
        font-size: 11.5px !important;
        font-weight: 500 !important;
        line-height: 1.3 !important;
        border-radius: 6px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        pointer-events: none !important;
    }

    /* Select All / Deselect All Buttons */
    .quanti-wrapper .quanti-btn {
        background-color: var(--v3-warm-ivory) !important;
        color: var(--v3-deep-eucalyptus) !important;
        border: 1px solid var(--v3-eucalyptus) !important;
        border-radius: 6px !important;
        font-weight: 600 !important;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease !important;
    }

    .quanti-wrapper .quanti-btn:hover {
        background-color: var(--v3-pale-eucalyptus) !important;
        color: var(--v3-deep-eucalyptus) !important;
    }

    .quanti-wrapper .quanti-btn.selected-all {
        background-color: var(--v3-eucalyptus) !important;
        color: #FFFFFF !important;
        border-color: var(--v3-eucalyptus) !important;
    }

    .quanti-wrapper .quanti-btn.selected-all:hover {
        background-color: var(--v3-deep-eucalyptus) !important;
        border-color: var(--v3-deep-eucalyptus) !important;
        color: #FFFFFF !important;
    }

    /* Left Content Intro Header */
    .shop-detail-intro {
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #ECE7DC;
    }

    .shop-detail-eyebrow {
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        color: #87374D;
        margin-bottom: 4px;
    }

    .shop-detail-title {
        font-family: 'Marcellus', Georgia, serif;
        font-size: clamp(24px, 2.1vw, 30px);
        font-weight: 400;
        line-height: 1.15;
        color: #292725;
        margin: 0 0 4px;
    }

    .shop-detail-sub {
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 15px;
        line-height: 1.5;
        color: #4F5852;
        margin: 0;
        max-width: 680px;
    }

    /* Right Sidebar (Cart contents & Products) */
    section.fw-area {
        background-color: #FFFFFF !important;
        border-left: 1px solid #E4DEC9 !important;
        box-shadow: -6px 0 24px rgba(48, 54, 50, 0.08) !important;
        color: var(--v3-charcoal) !important;
    }

    @media (min-width: 992px) {
        .envira-gallery {
            padding-right: 470px !important;
            padding-left: calc(max(0px, (100% - 1600px) / 2) + clamp(24px, 5vw, 96px)) !important;
            padding-right: 474px !important;
        }

        .envira-gallery>.container {
            width: 100% !important;
            max-width: 100% !important;
            padding-left: clamp(24px, 5vw, 96px) !important;
            padding-right: 16px !important;
            margin: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .decoding {
            max-height: calc(100vh - 290px) !important;
            overflow-y: auto !important;
        }

        section.fw-area {
            top: 0 !important;
            height: 100vh !important;
            z-index: 1045 !important;
            overflow: hidden !important;
            display: flex !important;
            flex-direction: column !important;
            padding: 12px 14px !important;
        }

        section.fw-area>.container {
            height: 100% !important;
            display: flex !important;
            flex-direction: column !important;
            padding: 0 !important;
        }

        section.fw-area .fw-area-wrap {
            height: 100% !important;
            display: flex !important;
            flex-direction: column !important;
            padding: 0 !important;
        }

        section.fw-area .fw-head {
            margin-bottom: 6px !important;
        }

        section.fw-area .cart-totals {
            padding: 6px 10px !important;
            margin-bottom: 6px !important;
        }

        section.fw-area .fw-products {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            margin-top: 2px !important;
        }

        section.fw-area .fw-products h4 {
            margin: 4px 0 6px !important;
            font-size: 14px !important;
        }

        section.fw-area .fw-products-box {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            height: auto !important;
            max-height: none !important;
            overflow-y: auto !important;
        }

        section.fw-area .fw-buttons {
            flex-shrink: 0 !important;
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 8px !important;
            margin-top: 8px !important;
            padding-top: 8px !important;
            border-top: 1px solid #ECE7DC !important;
            background: #FFFFFF !important;
        }

        section.fw-area .fw-buttons .quanti {
            margin: 0 !important;
            width: 100% !important;
        }

        section.fw-area .fw-buttons .quanti a {
            padding: 10px 8px !important;
            font-size: 12px !important;
            width: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
        }
    }

    section.fw-area .fw-head h4,
    section.fw-area .fw-products h4 {
        color: #292725 !important;
    }

    section.fw-area .fw-head .quanti a {
        background-color: var(--v3-eucalyptus) !important;
        color: #FFFFFF !important;
        border-radius: 5px !important;
        font-weight: 600 !important;
    }

    section.fw-area .fw-head .quanti a:hover {
        background-color: var(--v3-deep-eucalyptus) !important;
    }

    section.fw-area .cart-totals {
        background-color: var(--v3-warm-ivory) !important;
        border: 1px solid #E4DEC9 !important;
        border-radius: 8px !important;
        color: var(--v3-charcoal) !important;
    }

    section.fw-area .fw-products-cats select,
    section.fw-area select {
        border: 1px solid #C8D2CB !important;
        border-radius: 6px !important;
        color: var(--v3-charcoal) !important;
        background-color: var(--v3-warm-ivory) !important;
        font-weight: 500 !important;
        accent-color: var(--v3-eucalyptus) !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    }

    section.fw-area .fw-products-cats select:focus,
    section.fw-area select:focus {
        border-color: var(--v3-eucalyptus) !important;
        box-shadow: 0 0 0 3px rgba(80, 107, 91, 0.16) !important;
        outline: none !important;
    }

    section.fw-area select option:checked {
        background-color: var(--v3-eucalyptus) !important;
        color: #FFFFFF !important;
    }

    /* Custom V3 Select Dropdown (replaces OS blue highlight) */
    .v3-native-select-hidden {
        display: none !important;
    }

    .v3-custom-select {
        position: relative;
        width: 100%;
    }

    .v3-custom-select-trigger {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 8px 12px;
        background-color: var(--v3-warm-ivory);
        border: 1px solid #C8D2CB;
        border-radius: 6px;
        color: var(--v3-charcoal);
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        text-align: left;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .v3-custom-select.is-open .v3-custom-select-trigger,
    .v3-custom-select-trigger:focus {
        border-color: var(--v3-eucalyptus);
        box-shadow: 0 0 0 3px rgba(80, 107, 91, 0.16);
        outline: none;
    }

    .v3-custom-select-trigger span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .v3-custom-select-trigger i {
        font-size: 11px;
        color: var(--v3-eucalyptus);
        transition: transform 0.2s ease;
        flex-shrink: 0;
    }

    .v3-custom-select.is-open .v3-custom-select-trigger i {
        transform: rotate(180deg);
    }

    .v3-custom-select-menu {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background: #FFFFFF;
        border: 1px solid #D5DDD7;
        border-radius: 8px;
        box-shadow: 0 12px 28px rgba(48, 54, 50, 0.14);
        z-index: 1060;
        max-height: 220px;
        overflow-y: auto;
        padding: 4px;
        display: none;
    }

    .v3-custom-select.is-open .v3-custom-select-menu {
        display: block;
    }

    .v3-custom-select-option {
        padding: 7px 10px;
        font-size: 13.5px;
        color: var(--v3-charcoal);
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .v3-custom-select-option:hover {
        background-color: var(--v3-pale-eucalyptus);
        color: var(--v3-deep-eucalyptus);
    }

    .v3-custom-select-option.is-selected {
        background-color: var(--v3-eucalyptus);
        color: #FFFFFF;
        font-weight: 600;
    }

    section.fw-area table tr.active-product,
    section.fw-area table tr:hover {
        background-color: var(--v3-pale-eucalyptus) !important;
    }

    section.fw-area .fw-buttons .quanti a,
    section.fw-area .add-to-cart-btn,
    section.fw-area .fw-area-btn a,
    section.fw-area .fw-area-btn button {
        background-color: var(--v3-eucalyptus) !important;
        border: 1px solid var(--v3-eucalyptus) !important;
        color: #FFFFFF !important;
        border-radius: 6px !important;
        font-weight: 600 !important;
        transition: background-color 0.2s ease, border-color 0.2s ease !important;
    }

    section.fw-area .fw-buttons .quanti a:hover,
    section.fw-area .add-to-cart-btn:hover,
    section.fw-area .fw-area-btn a:hover,
    section.fw-area .fw-area-btn button:hover {
        background-color: var(--v3-deep-eucalyptus) !important;
        border-color: var(--v3-deep-eucalyptus) !important;
        color: #FFFFFF !important;
    }

    /* Image Preview Modal (#ImgViewer) */
    #ImgViewer {
        z-index: 9999999 !important;
    }

    #ImgViewer .modal-dialog {
        max-width: min(760px, 92vw) !important;
        margin: 1.5rem auto !important;
    }

    #ImgViewer .modal-content {
        background-color: var(--v3-warm-ivory) !important;
        border: 1px solid #E4DEC9 !important;
        border-radius: 14px !important;
        overflow: hidden !important;
        box-shadow: 0 24px 60px rgba(20, 26, 22, 0.35) !important;
    }

    #ImgViewer .modal-header {
        background-color: var(--v3-eucalyptus) !important;
        color: #FFFFFF !important;
        border-bottom: 3px solid var(--v3-dusty-pink) !important;
        padding: 12px 18px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        position: static !important;
    }

    #ImgViewer .modal-title-v3 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 18px;
        font-weight: 400;
        color: #FFFFFF;
        margin: 0;
    }

    #ImgViewer #modal-close {
        position: static !important;
        width: 34px !important;
        height: 34px !important;
        border-radius: 50% !important;
        background: rgba(255, 255, 255, 0.16) !important;
        color: #FFFFFF !important;
        border: none !important;
        font-size: 22px !important;
        line-height: 1 !important;
        opacity: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 !important;
        margin: 0 !important;
        cursor: pointer !important;
        transition: background-color 0.2s ease !important;
    }

    #ImgViewer #modal-close:hover {
        background: rgba(255, 255, 255, 0.28) !important;
    }

    #ImgViewer .modal-body {
        background-color: var(--v3-warm-ivory) !important;
        padding: 18px !important;
        text-align: center !important;
    }

    #ImgViewer #modal-img {
        max-width: 100% !important;
        max-height: 72vh !important;
        width: auto !important;
        height: auto !important;
        object-fit: contain !important;
        border-radius: 10px !important;
        background-color: #FFFFFF !important;
        box-shadow: 0 8px 24px rgba(48, 54, 50, 0.10) !important;
        margin: 0 auto !important;
        display: block !important;
    }

    /* V3 Theme Toast Notification */
    #toast-container {
        z-index: 999999 !important;
    }

    #add_to_cart_toast {
        background-color: var(--v3-deep-eucalyptus) !important;
        color: #FFFFFF !important;
        border: 1px solid var(--v3-eucalyptus) !important;
        border-radius: 10px !important;
        box-shadow: 0 12px 28px rgba(48, 54, 50, 0.24) !important;
        font-family: 'Figtree', 'DM Sans', sans-serif !important;
    }

    #add_to_cart_toast .toast-body {
        color: #FFFFFF !important;
        font-weight: 500 !important;
        font-size: 14px !important;
    }

    #add_to_cart_toast .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%) !important;
        opacity: 0.9 !important;
    }

    @media (max-width: 767px) {
        .v3-scroll-controls {
            display: none !important;
        }

        .v3-footer {
            padding-bottom: 136px !important;
        }

        .fw-buttons {
            position: fixed !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            z-index: 1020 !important;
            background: #FFFFFF !important;
            border-top: 1px solid #E4DEC9 !important;
            box-shadow: 0 -4px 16px rgba(48, 54, 50, 0.08) !important;
            padding: 12px 14px calc(12px + env(safe-area-inset-bottom)) !important;
            margin: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 10px !important;
        }

        .fw-buttons .quanti {
            width: 100% !important;
            margin: 0 !important;
        }

        .fw-buttons .quanti a {
            width: 100% !important;
            height: 42px !important;
            min-height: 42px !important;
            padding: 0 16px !important;
            margin: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 8px !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            line-height: 1.2 !important;
            text-align: center !important;
        }

        .fw-buttons .quanti a#add-to-cart {
            background-color: #526F60 !important;
            border: 1.5px solid #526F60 !important;
            color: #FFFFFF !important;
        }

        .fw-buttons .quanti a:not(#add-to-cart) {
            background-color: #FFFFFF !important;
            border: 1.5px solid #C8D2CB !important;
            color: #354D40 !important;
        }
    }
</style>
@endsection
@section('content')
@php
$CartService = app(App\Services\CartService::class);

// function getS3Img($str, $size){
// $str = str_replace('raw/', '', $str);
// $str = preg_replace('/(.*)(\/[^\/]*?$)/', "$1/$size$2", $str);
// return $str;
// }

// function getS3ImgName($str){
// $str = preg_replace('/.*\/([^\/]*?$)/', "$1", $str);
// return $str;
// }
@endphp

<section class="envira-gallery">
    <div class="container">
        <div class="shop-detail-intro">
            <div class="shop-detail-eyebrow">STEP 2 &bull; CHOOSE PRINTS &amp; SIZES</div>
            <h1 class="shop-detail-title">Your Uploaded Photos</h1>
            <p class="shop-detail-sub">Select your photos below, then choose print sizes &amp; quantities on the right.</p>
        </div>
        <div class="coupon-wrapper d-none" id="add_to_cart_msg">
            <p class="text-center">Item added to cart successfully.
            </p>
        </div>
        <div class="decoding">

            @if(Session::has('temImages'))

            @php
            $counter = 1;
            @endphp
            @foreach($imageName as $temImages)
            <div class="decoding-wrapper selected-images">

                <a href="javascript:void(0)" class="product-img">
                    {{-- <img class="main_check_img" src="{{ getS3Img2($temImages, 'medium') }}" data-src="{{ getS3Img2($temImages, 'original') }}" alt=""> --}}
                    <img class="main_check_img" src="{{ getS3Img2($temImages, 'raw') }}" data-src="{{ getS3Img2($temImages, 'raw') }}" alt="{{ getS3ImgName($temImages) }}">
                </a>

                {{-- <input type="checkbox" name="selected-image[]" value="0" class="d-none" data-img="{{ getS3Img2($temImages, 'original') }}" id="image-checkbox-{{ $counter }}"> --}}

                <input type="checkbox" name="selected-image[]" value="0" class="d-none" data-img="{{ getS3Img2($temImages, 'raw') }}" id="image-checkbox-{{ $counter }}">

                <div id="unchecked-img-{{ $counter }}" class="common_check unchecked-img" onclick="check_img({{ $counter }})" title="Select photo">
                    <i class="fa-solid fa-check" aria-hidden="true"></i>
                </div>
                <div id="checked-img-{{ $counter }}" class="d-none common_check checked-img" onclick="uncheck_img({{ $counter }})" title="Selected (click to unselect)">
                    <i class="fa-solid fa-check" aria-hidden="true"></i>
                </div>
                <p class="title_image_p">{{ getS3ImgName($temImages) }}</p>
            </div>
            @php
            $counter++;
            @endphp
            @endforeach

            @endif

        </div>
        <div class="quanti-wrapper">
            <div class="quanti">
                <a class="quanti-btn selected-all" id="selectall">Select All</a>
                <a class="quanti-btn" id="deselectall">Deselect All</a>
            </div>
        </div>
    </div>
</section>


<div id="ImgViewer" class="modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title-v3">Photo Preview</h5>
                <button type="button" class="close" id="modal-close" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body">
                <img src="" alt="image" id="modal-img">
            </div>
        </div>
    </div>
</div>

<!-- Package Restriction Modal -->
<div class="modal fade" id="packageRestrictionModal" tabindex="-1" role="dialog" aria-labelledby="packageRestrictionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 0;">
            <div class="modal-header" style="background-color: #f8f9fa; border-radius: 0;">
                <h5 class="modal-title text-dark" id="packageRestrictionModalLabel">
                    <i class="fas fa-exclamation-triangle text-danger"></i> Package Restriction Violation
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #dc3545; font-size: 1.5rem;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="background-color: #ffffff; padding: 20px;">
                <div class="alert alert-info" style="border-radius: 6px; border-left: 4px solid #506B5B;">
                    <i class="fas fa-info-circle"></i> You cannot add these items to your cart because they exceed the package restrictions.
                </div>
                <div id="restriction-message"></div>
            </div>
            <div class="modal-footer" style="background-color: #f8f9fa; border-radius: 0;">
                <button type="button" class="btn btn-danger" data-dismiss="modal" style="border-radius: 0; padding: 8px 20px;">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<section class="fw-area">
    <div class="container">
        <div class="fw-area-wrap">
            <div class="fw-head">
                <h4>Cart contents</h4>
                <div class="quanti">
                    <a href="{{ route('cart') }}">VIEW CART</a>
                </div>
            </div>
            <div class="cart-totals">
                <div class="cart-items">
                    <span id="cart-total-itmes"><span class="show-details">0</span>items</span>
                </div>
                <div class="cart-items">
                    <span id="cart-total-price">$<span class="show-details">0.00</span> </span>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; margin: 12px 0; padding: 10px 12px; background: #FAF7F0; border: 1px solid #E4DEC9; border-radius: 8px;">
                <span style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; flex: 0 0 32px; color: #506B5B; background: #fff; border-radius: 50%; border: 1px solid #E4DEC9;">
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                </span>
                <span style="line-height: 1.3;">
                    <small style="display: block; color: #6c757d;">Shopping Country</small>
                    <strong id="shopping-country-name" style="display: block; color: #222;">
                        {{ $shippingCountry === 'NZ' ? 'New Zealand' : 'Australia' }}
                    </strong>
                </span>
            </div>
            <div class="fw-products">
                <h4>PRODUCTS</h4>
                <div class="shop-filter-row" style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px;">
                    <div class="fw-products-cats" style="flex: 0 0 42%; margin-bottom: 0;">
                        <select name="shop_shipping_country" id="shop-shipping-country">
                            @foreach ($shippingCountries as $country)
                            <option value="{{ $country->code }}" {{ $shippingCountry === $country->code ? 'selected' : '' }}>
                                {{ $country->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="fw-products-cats" style="flex: 1; min-width: 0; margin-bottom: 0;">
                        <select name="category" id="category">
                            <option value="all">All</option>
                            @foreach ($productCategories as $productCategory)
                            <option value="{{ $productCategory->slug }}">{{ ucfirst($productCategory->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Wedding Package Dropdown (Hidden by default) -->
                <div class="fw-products-cats wedding-package-dropdown" id="wedding-package-dropdown" style="display: none;">
                    <select name="wedding_package" id="wedding-package-select">
                        <option value="">Select Wedding Package</option>
                        <!-- Wedding packages will be loaded here via AJAX -->
                    </select>
                </div>

                <!-- Package Restrictions Display (Hidden by default) -->
                <div class="package-restrictions-info" id="package-restrictions-info" style="display: none; border: 1px solid rgb(230 228 223); border-radius: 4px; padding: 6px 10px; margin: 8px 0;background:#f6f6f6;">
                    <div class="restrictions-inline" style="background-color: transparent; text-align: center;">
                        <span style="color: #f12626; font-size: 10px; font-weight: 500;">
                            <i class="fas fa-info-circle"></i>
                            <span id="restrictions-content">Package Restrictions</span>
                        </span>
                    </div>
                </div>
                <div class="fw-products-box">
                    <table>
                        <thead>
                            <tr>
                                <th>QTY</th>
                                <th>DESCRIPTION</th>
                                <th>PRICE</th>
                                <th>TOTAL</th>
                            </tr>
                        </thead>
                        <tbody id="products-main">
                            @foreach($products as $key => $product)
                            @php
                            $product_sale_price = $CartService->getProductSalePrice($product->id);
                            @endphp
                            <tr class="gi-prod">
                                <td>
                                    <input type="number" name="quantity" id="quantity-{{$key}}"
                                        data-price="{{ isset($product_sale_price) && !empty($product_sale_price) ? $product_sale_price : $product->product_price }}"
                                        data-productid="{{ $product->id }}">
                                </td>
                                <td>
                                    {{ $product->product_title }}
                                </td>
                                <td>
                                    <span class="product-s-price">

                                        ${{ isset($product_sale_price) && !empty($product_sale_price) ? $product_sale_price : $product->product_price  }}

                                    </span>
                                </td>
                                <td>
                                    <span id="quantity-price-{{$key}}">$ <span class="show-details">0.00</span> </span>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

            </div>
        </div>
        <div class="fw-buttons">
            <div class="quanti">
                <a href="#" id="add-to-cart">ADD TO CART</a>
            </div>
            <div class="quanti">
                <a href="{{ route('cart') }}">VIEW CART / CHECKOUT</a>
            </div>
        </div>
    </div>

    <div id="countryConflictModal" role="dialog" aria-modal="true" aria-labelledby="countryConflictModalLabel"
        style="display: none; position: fixed; inset: 0; z-index: 9999999; background: rgba(20, 26, 22, 0.65); backdrop-filter: blur(3px);">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 92%; max-width: 520px; background: #FAF7F0; color: #303632; border: 1px solid #E4DEC9; border-radius: 14px; overflow: hidden; box-shadow: 0 24px 60px rgba(20, 26, 22, 0.35); font-family: 'Figtree', 'DM Sans', sans-serif;">
            <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; background: #506B5B; color: #FFFFFF; border-bottom: 3px solid #E1B1BA;">
                <h5 id="countryConflictModalLabel" style="margin: 0; color: #FFFFFF; font-family: 'Marcellus', Georgia, serif; font-size: 19px; font-weight: 400; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-exclamation-triangle" style="color: #E1B1BA; font-size: 16px;"></i> Different Shipping Country
                </h5>
                <button type="button" class="country-conflict-cancel" aria-label="Close"
                    style="width: 32px; height: 32px; border-radius: 50%; border: 0; background: rgba(255, 255, 255, 0.16); color: #FFFFFF; font-size: 20px; line-height: 1; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">&times;</button>
            </div>
            <div style="padding: 22px 24px; background: #FAF7F0;">
                <p id="country-conflict-message" style="color: #303632; font-family: 'Figtree', 'DM Sans', sans-serif; font-size: 15.5px; line-height: 1.6; margin: 0;"></p>
            </div>
            <div style="display: flex; justify-content: flex-end; flex-wrap: wrap; gap: 10px; padding: 14px 22px; background: #FFFFFF; border-top: 1px solid #ECE7DC;">
                <button type="button" class="btn country-conflict-cancel" style="background: #FAF7F0; color: #303632; border: 1px solid #C8D2CB; border-radius: 6px; padding: 8px 18px; font-family: 'Figtree', 'DM Sans', sans-serif; font-size: 14px; font-weight: 600;">Cancel</button>
                <button type="button" class="btn" id="clear-country-conflict-cart" style="background: #506B5B; color: #FFFFFF; border: 1px solid #506B5B; border-radius: 6px; padding: 8px 18px; font-family: 'Figtree', 'DM Sans', sans-serif; font-size: 14px; font-weight: 600;">Replace Cart</button>
            </div>
        </div>
    </div>

    <div id="toast-container" class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="add_to_cart_toast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    Item added to cart successfully!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

</section>
@endsection
@section('scripts')
<script>
    function showShopAlert(title, message) {
        if (typeof window.showV3Notice === 'function') {
            window.showV3Notice(title || 'Notice', message || '', 'OK');
        } else {
            alert(message);
        }
    }

    function check_img(counter) {
        var $input = $("#image-checkbox-" + counter);
        var $checkedImg = $("#checked-img-" + counter);
        var $uncheckedImg = $("#unchecked-img-" + counter);

        $input.val("1");
        $checkedImg.removeClass('d-none');
        $uncheckedImg.addClass('d-none');
    }

    function uncheck_img(counter) {
        var $input = $("#image-checkbox-" + counter);
        var $checkedImg = $("#checked-img-" + counter);
        var $uncheckedImg = $("#unchecked-img-" + counter);

        $input.val("0");
        $checkedImg.addClass('d-none');
        $uncheckedImg.removeClass('d-none');
    }


    $(document).ready(function() {

        $(document).on('keyup change', "input[name=quantity]", function() {
            updateCartTotals();
        });

        $(".product-img").on('click', function() {
            $("#modal-img").attr('src', $(this).children('img').attr('data-src'));
            $("#ImgViewer").modal('show');
        });

        $("#modal-close").on('click', function() {
            $("#ImgViewer").modal('hide');
        })

        // Event listener for "Add to Cart" button
        $("#add-to-cart").on('click', function(event) {
            event.preventDefault(); // Prevent default action

            // Check package validation first
            checkPackageValidation(function(isValid) {
                if (!isValid) {
                    return false; // Stop if validation fails
                }

                // Proceed with adding to cart

                console.log('cart added');
                addItemsToCart();
            });
        });

        function addItemsToCart() {
            let cartItems = [];
            let total = 0;
            let selectedImages = [];
            $("input[name=quantity]").each(function() {
                let quantity = $(this).val();

                if (quantity !== '' && quantity > 0) {
                    let price = parseFloat($(this).data('price'));
                    let productId = $(this).data('productid');
                    let testPrint = $(this).data('testprint');
                    let testPrintPrice = $(this).data('test_print_price');
                    let testPrintQty = $(this).data('test_print_qty');
                    let testPrintCategory_id = $(this).data('category_id');
                    let is_package = $(this).data('is_package') || 0;
                    let package_price = $(this).data('package_price') || null;
                    let package_product_id = $(this).data('package_product_id') || null;
                    let category_id = $(this).data('category_id') || null;

                    let totalPrice = quantity * price;
                    total += totalPrice;
                    cartItems.push({
                        product_id: productId,
                        quantity: parseFloat(quantity),
                        price: price,
                        testPrint: testPrint,
                        testPrintPrice: testPrintPrice,
                        testPrintQty: testPrintQty,
                        testPrintCategory_id: testPrintCategory_id,
                        is_package: is_package,
                        package_price: package_price,
                        package_product_id: package_product_id,
                        category_id: category_id
                    });
                }
            });

            $("input[name='selected-image[]']").each(function() {
                if ($(this).val() == "1") {
                    selectedImages.push($(this).data('img'));
                }
            });

            if (selectedImages === null || selectedImages.length === 0) {
                showShopAlert('Select a Photo', 'Please select an image');
                return false;
            }

            if (cartItems.length > 0) {

                $.ajax({
                    url: "{{ route('add-to-cart') }}", // Replace with your route
                    method: 'POST',
                    data: {
                        cart_items: cartItems,
                        total: total,
                        selectedImages: selectedImages,
                        item_type: 'shop',
                        '_token': "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.error == true) {
                            if (response.country_conflict) {
                                $('#country-conflict-message').text(response.message);
                                $('#countryConflictModal').stop(true, true).fadeIn(150);

                                $('.country-conflict-cancel').off('click').on('click', function() {
                                    $('#countryConflictModal').stop(true, true).fadeOut(150);
                                });

                                $('#countryConflictModal').off('click.countryConflict').on('click.countryConflict', function(event) {
                                    if (event.target === this) {
                                        $(this).stop(true, true).fadeOut(150);
                                    }
                                });

                                $('#clear-country-conflict-cart').off('click').on('click', function() {
                                    var $button = $(this);
                                    $button.prop('disabled', true).text('Replacing Cart...');

                                    $.post("{{ route('clear-cart') }}", {
                                            '_token': "{{ csrf_token() }}"
                                        })
                                        .done(function() {
                                            $('#countryConflictModal').stop(true, true).fadeOut(150);
                                            $("#add-to-cart").trigger('click');
                                        })
                                        .fail(function() {
                                            $('#country-conflict-message').text('Unable to clear the existing cart. Please try again.');
                                        })
                                        .always(function() {
                                            $button.prop('disabled', false).text('Replace Cart');
                                        });
                                });
                            } else if (!response.country_conflict) {
                                showShopAlert('Notice', response.message);
                            }
                        } else {
                            if (response && response.ecommerce && typeof window.dypPushEcommerce === 'function') {
                                window.dypPushEcommerce('add_to_cart', response.ecommerce);
                            }
                            var toastElement = new bootstrap.Toast(document.getElementById('add_to_cart_toast'));
                            toastElement.show();

                            $('.kt-cart-total').text(response.count);

                            $("input[name=quantity]").each(function() {
                                $(this).val('');
                                $(this).removeAttr('readonly');
                            });
                            $(".show-details").text("0.00");
                            $("#cart-total-itmes").children(".show-details").text("0");

                            setTimeout(function() {
                                location.reload();
                            }, 2000);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error adding items to cart:', error);
                    }
                });
            } else {
                showShopAlert('No Items Selected', 'No items to add to cart!');
            }
        }

        // Function to update the cart totals

        // Initial update of cart totals on page load
        updateCartTotals();
    });


    function checkPackageValidation(callback) {
        // Use cart data that's already available on the page
        @php
        $cartItemsData = [];
        if ($cart && $cart - > items) {
            foreach($cart - > items as $item) {
                $cartItemsData[] = [
                    'product_id' => $item - > product_id,
                    'quantity' => $item - > quantity,
                    'is_package' => $item - > is_package ?? 0,
                    'package_product_id' => $item - > package_product_id ?? null,
                    'category_id' => $item - > product - > category_id ?? null,
                    'product_type' => $item - > product_type ?? null
                ];
            }
        }
        @endphp
        var currentCartItems = @json($cartItemsData);

        // Load wedding packages JSON
        $.get("{{ route('wedding-packages-json') }}", function(packages) {
            // Get items being added to cart
            let newCartItems = [];
            let hasPackageItems = false;
            let packageSlug = '';

            // Get selected images count
            let selectedImagesCount = 0;
            $("input[name='selected-image[]']").each(function() {
                if ($(this).val() == "1") {
                    selectedImagesCount++;
                }
            });

            $("input[name=quantity]").each(function() {
                let quantity = $(this).val();
                if (quantity > 0) {
                    let is_package = $(this).data('is_package') || 0;
                    let package_product_id = $(this).data('package_product_id') || null;
                    let category_id = $(this).data('category_id') || null;
                    let package_slug = $(this).data('package_slug') || '';

                    if (is_package == 1) {
                        hasPackageItems = true;
                        packageSlug = package_slug;

                        // Calculate total quantity: product quantity × selected images count
                        let totalQuantity = parseFloat(quantity) * selectedImagesCount;

                        newCartItems.push({
                            product_id: $(this).data('productid'),
                            quantity: totalQuantity, // This is now the total quantity for all images
                            is_package: is_package,
                            package_product_id: package_product_id,
                            category_id: category_id
                        });
                    } else {
                        // For non-package items, use original quantity
                        newCartItems.push({
                            product_id: $(this).data('productid'),
                            quantity: parseFloat(quantity),
                            is_package: is_package,
                            package_product_id: package_product_id,
                            category_id: category_id
                        });
                    }
                }
            });

            if (hasPackageItems && packageSlug) {
                // Find the package in JSON
                var package = packages.packages.find(p => p.slug === packageSlug);

                if (package && package.restrictions) {
                    var restrictions = package.restrictions;

                    // Dynamic type counting
                    var existingTypeCounts = {};
                    var newTypeCounts = {};
                    var packageProductId = null;

                    // Get package product ID from new items
                    if (newCartItems.length > 0 && newCartItems[0].package_product_id) {
                        packageProductId = newCartItems[0].package_product_id;
                    }

                    // Count existing cart items for this package
                    if (currentCartItems && currentCartItems.length > 0 && packageProductId) {
                        currentCartItems.forEach(function(item) {
                            if (item.is_package == 1 && item.package_product_id == packageProductId) {
                                // Find the frame type for this category_id
                                var frame = package.frames.find(f => f.category_id == item.category_id);
                                if (frame && frame.type) {
                                    var typeKey = frame.type.toLowerCase().replace(/\s+/g, '_');
                                    if (!existingTypeCounts[typeKey]) {
                                        existingTypeCounts[typeKey] = 0;
                                    }
                                    existingTypeCounts[typeKey] += parseInt(item.quantity);
                                }
                            }
                        });
                    }

                    // Count new items being added
                    newCartItems.forEach(function(item) {
                        if (item.is_package == 1) {
                            // Find the frame type for this category_id
                            var frame = package.frames.find(f => f.category_id == item.category_id);
                            if (frame && frame.type) {
                                var typeKey = frame.type.toLowerCase().replace(/\s+/g, '_');
                                if (!newTypeCounts[typeKey]) {
                                    newTypeCounts[typeKey] = 0;
                                }
                                newTypeCounts[typeKey] += parseInt(item.quantity);
                            }
                        }
                    });

                    // Check restrictions dynamically
                    var violations = [];

                    for (var restrictionType in restrictions) {
                        var restriction = restrictions[restrictionType];
                        var typeKey = restrictionType; // e.g., "photo_prints", "canvas_prints"
                        var existingCount = existingTypeCounts[typeKey] || 0;
                        var newCount = newTypeCounts[typeKey] || 0;
                        var totalCount = existingCount + newCount;
                        var limit = restriction.total_limit;

                        if (totalCount > limit) {
                            var typeDisplayName = typeKey.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                            var violation = `${typeDisplayName} limit exceeded. You have ${existingCount} in cart and trying to add ${newCount} more, but the limit is ${limit}.`;
                            violations.push(violation);
                        }
                    }

                    if (violations.length > 0) {
                        var message = `
                        <div class="package-violation" style="background-color: #f8f9fa; padding: 15px; border-radius: 0;">
                            <h6 class="text-danger mb-3" style="font-weight: bold;">
                                <i class="fas fa-gift"></i> ${package.name}
                            </h6>
                            <div class="violations-list">
                                <ul class="list-unstyled mb-0">
                    `;

                        violations.forEach(function(violation) {
                            message += `<li class="mb-2" style="color: #6c757d; font-size: 14px;"><i class="fas fa-times-circle text-danger"></i> ${violation}</li>`;
                        });

                        message += `
                                </ul>
                            </div>
                        </div>
                    `;

                        // Show modal with violation message
                        $('#restriction-message').html(message);
                        $('#packageRestrictionModal').modal('show');

                        // Ensure close button works
                        $('#packageRestrictionModal .close, #packageRestrictionModal [data-dismiss="modal"]').off('click').on('click', function() {
                            $('#packageRestrictionModal').modal('hide');
                        });

                        callback(false); // Prevent adding to cart
                        return;
                    } else {
                        callback(true); // Allow adding to cart
                        return;
                    }
                }
            }

            callback(true); // No package items or no restrictions, allow
        }).fail(function() {
            callback(true); // Allow if JSON fails to load
        });
    }


    function updateCartTotals() {
        var total = 0;
        var totalQuantity = 0;

        var testPrintTotal = 0;
        var testPrintTotalQuantity = 0;
        var is_test_print = 0;

        $("input[name=quantity]").each(function() {
            var quantity = $(this).val();
            var rowId = $(this).attr('id').split('-')[1];

            var testprint = $(this).data('testprint');
            if (testprint) {
                is_test_print += testprint;
                var test_print_price = $(this).data('test_print_price');
                var test_print_qty = $(this).data('test_print_qty');
                console.log(test_print_qty, 'test_print_qty');

                var testPrintTotalPrice = test_print_qty * test_print_price;
                testPrintTotal += testPrintTotalPrice;
                testPrintTotalQuantity += test_print_qty;
            }

            var price = parseFloat($(this).data('price'));

            var totalPrice = quantity * price;
            total += totalPrice;
            totalQuantity += +quantity;

            if (quantity == '') {
                totalPrice = 0;
                testPrintTotalPrice = 0;
                if (testprint) {
                    $("#quantity-price-" + rowId).children('.show-details').text(testPrintTotalPrice.toFixed(2));
                } else {
                    $("#quantity-price-" + rowId).children('.show-details').text(totalPrice.toFixed(2));
                }
            }

            if (quantity !== '' && quantity > 0) {
                if (testprint) {
                    $("#quantity-price-" + rowId).children('.show-details').text(testPrintTotalPrice.toFixed(2));
                } else {
                    $("#quantity-price-" + rowId).children('.show-details').text(totalPrice.toFixed(2));
                }
            }
        });

        if (is_test_print != 0) {
            console.log(is_test_print, 'test1');
            console.log(testPrintTotalQuantity);
            $("#cart-total-price").children('.show-details').text(testPrintTotal.toFixed(2));
            $("#cart-total-itmes").children('.show-details').text(totalQuantity);
        } else {
            console.log(is_test_print, 'test122');
            is_test_print = 0;
            console.log(totalQuantity, 'totalQuantity');
            $("#cart-total-price").children('.show-details').text(total.toFixed(2));
            $("#cart-total-itmes").children('.show-details').text(totalQuantity);
        }

    }


    var shopShippingPreviousCountry = $("#shop-shipping-country").val();
    var pendingShopShippingCountry = null;

    function applyShopShippingCountryResponse(response) {
        var categoryOptions = '<option value="all">All</option>';
        $('#shopping-country-name').text($('#shop-shipping-country option:selected').text().trim());

        (response.categories || []).forEach(function(category) {
            categoryOptions += '<option value="' + category.slug + '">' + category.name + '</option>';
        });

        $('#category').html(categoryOptions).val('all').trigger('change');
        shopShippingPreviousCountry = response.country_code;
        pendingShopShippingCountry = null;
    }

    function bindCountryConflictModal(message, onReplace) {
        $('#country-conflict-message').text(message);
        $('#countryConflictModal').stop(true, true).fadeIn(150);

        $('.country-conflict-cancel').off('click').on('click', function() {
            $('#countryConflictModal').stop(true, true).fadeOut(150);
            if (shopShippingPreviousCountry) {
                $('#shop-shipping-country').val(shopShippingPreviousCountry);
            }
            pendingShopShippingCountry = null;
        });

        $('#countryConflictModal').off('click.countryConflict').on('click.countryConflict', function(event) {
            if (event.target === this) {
                $(this).stop(true, true).fadeOut(150);
                if (shopShippingPreviousCountry) {
                    $('#shop-shipping-country').val(shopShippingPreviousCountry);
                }
                pendingShopShippingCountry = null;
            }
        });

        $('#clear-country-conflict-cart').off('click').on('click', function() {
            var $button = $(this);
            $button.prop('disabled', true).text('Replacing Cart...');
            onReplace($button);
        });
    }

    $("#shop-shipping-country").on('change', function() {
        var $select = $(this);
        var countryCode = $select.val();
        pendingShopShippingCountry = countryCode;

        $.post("{{ route('shop-shipping-country') }}", {
                country_code: countryCode,
                force_clear: 0,
                '_token': "{{ csrf_token() }}"
            })
            .done(function(response) {
                if (response.country_conflict) {
                    $select.val(shopShippingPreviousCountry);
                    bindCountryConflictModal(response.message, function($button) {
                        $.post("{{ route('shop-shipping-country') }}", {
                                country_code: pendingShopShippingCountry || countryCode,
                                force_clear: 1,
                                '_token': "{{ csrf_token() }}"
                            })
                            .done(function(clearResponse) {
                                $('#countryConflictModal').stop(true, true).fadeOut(150);
                                $('#shop-shipping-country').val(clearResponse.country_code);
                                applyShopShippingCountryResponse(clearResponse);
                                $('.kt-cart-total').text('0');
                            })
                            .fail(function() {
                                $('#country-conflict-message').text('Unable to replace the cart. Please try again.');
                            })
                            .always(function() {
                                $button.prop('disabled', false).text('Replace Cart');
                            });
                    });
                    return;
                }

                applyShopShippingCountryResponse(response);
            })
            .fail(function() {
                showShopAlert('Country Change Failed', 'Unable to change the country. Please try again.');
                $select.val(shopShippingPreviousCountry);
                window.location.reload();
            });
    });

    $("#category").on('change', function() {
        var selectedCategory = $(this).val();
        var total = 0;
        var totalQuantity = 0;

        // Show/hide wedding package dropdown based on category selection
        if (selectedCategory === 'wedding-package') {
            $('#wedding-package-dropdown').show();
            loadWeddingPackages();
            // Hide cart totals when wedding package is selected
            $('.cart-totals').hide();
        } else {
            $('#wedding-package-dropdown').hide();
            $('#wedding-package-select').val('');
            // Show cart totals for other categories
            $('.cart-totals').show();
            // Show price and total columns for non-wedding package categories
            $('th:nth-child(3), th:nth-child(4)').show();
            $('td:nth-child(3), td:nth-child(4)').show();
        }

        $.post("{{ route('products-by-category') }}", {
                slug: selectedCategory,
                '_token': "{{ csrf_token() }}"
            },
            function(res) {
                // updateCartTotals();
                $("#products-main").html(res);
                // updateCartTotals();
            });
        $("#cart-total-price").children('.show-details').text(total.toFixed(2));
        $("#cart-total-itmes").children('.show-details').text(totalQuantity);
    })
</script>
<script>
    $(document).ready(function() {
        $('#selectall').click(function() {
            $('input[name="selected-image[]"]').each(function() {
                $(this).prop('checked', true);
                $(this).val("1");
                $(this).siblings('.unchecked-img').addClass('d-none');
                $(this).siblings('.checked-img').removeClass('d-none');
            });;
        });

        $('#deselectall').click(function() {
            $('.selected-images input[type="checkbox"]').each(function() {
                $(this).prop('checked', false);
                $(this).val("0");
                $(this).nextAll('.checked-img').addClass('d-none');
                $(this).nextAll('.unchecked-img').removeClass('d-none');
            });
        });
    });

    // Function to load wedding packages
    function loadWeddingPackages() {
        $.get("{{ route('wedding-packages-list') }}", function(data) {
            var options = '<option value="">Select Wedding Package</option>';
            data.forEach(function(package) {
                options += '<option value="' + package.slug + '">' + package.name + ' - $' + package.price + '</option>';
            });
            $('#wedding-package-select').html(options);
        });
    }

    // Wedding package dropdown change event
    $("#wedding-package-select").on('change', function() {
        var selectedPackage = $(this).val();
        if (selectedPackage) {
            // Load the specific wedding package frames
            loadWeddingPackageFrames(selectedPackage);
            // Load and display package restrictions
            loadPackageRestrictions(selectedPackage);
            // Hide price and total columns for wedding package items
            $('th:nth-child(3), th:nth-child(4)').hide();
            $('td:nth-child(3), td:nth-child(4)').hide();
        } else {
            // Clear the products table
            $("#products-main").html('<tr><td colspan="4" style="text-align: center; padding: 20px;">Please select a wedding package</td></tr>');
            // Hide package restrictions
            $('#package-restrictions-info').hide();
            // Show price and total columns when no package is selected
            $('th:nth-child(3), th:nth-child(4)').show();
            $('td:nth-child(3), td:nth-child(4)').show();
        }
    });

    // Function to load wedding package frames
    function loadWeddingPackageFrames(packageSlug) {
        $.post("{{ route('wedding-package-frames') }}", {
            package_slug: packageSlug,
            '_token': "{{ csrf_token() }}"
        }, function(res) {
            $("#products-main").html(res);
            // Hide price and total columns after loading wedding package frames
            $('th:nth-child(3), th:nth-child(4)').hide();
            $('td:nth-child(3), td:nth-child(4)').hide();
        });
    }

    // Function to load package restrictions
    function loadPackageRestrictions(packageSlug) {
        $.get("{{ route('wedding-packages-json') }}", function(packages) {
            var package = packages.packages.find(p => p.slug === packageSlug);
            if (package && package.restrictions) {
                var restrictions = [];

                for (var restrictionType in package.restrictions) {
                    var restriction = package.restrictions[restrictionType];
                    var typeDisplayName = restrictionType.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                    var quantity = restriction.total_limit;
                    // var itemText = quantity === 1 ? typeDisplayName : typeDisplayName + 's';
                    restrictions.push(quantity + ' ' + typeDisplayName);
                }

                var restrictionsText = 'Package Includes: ' + restrictions.join(' & ');
                $('#restrictions-content').html(restrictionsText);
                $('#package-restrictions-info').show();
            } else {
                $('#package-restrictions-info').hide();
            }
        }).fail(function() {
            $('#package-restrictions-info').hide();
        });
    }
</script>
<script>
    (function() {
        var initV3Dropdowns = function() {
            var enhanceSelect = function(selectEl) {
                if (!selectEl || selectEl.dataset.v3Enhanced === '1') return;
                selectEl.dataset.v3Enhanced = '1';

                var wrapper = document.createElement('div');
                wrapper.className = 'v3-custom-select';

                var trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'v3-custom-select-trigger';

                var label = document.createElement('span');
                var icon = document.createElement('i');
                icon.className = 'fa-solid fa-chevron-down';
                trigger.appendChild(label);
                trigger.appendChild(icon);

                var menu = document.createElement('div');
                menu.className = 'v3-custom-select-menu';

                var rebuildOptions = function() {
                    menu.innerHTML = '';
                    var selectedOpt = selectEl.options[selectEl.selectedIndex];
                    label.textContent = selectedOpt ? selectedOpt.textContent.trim() : '';

                    Array.prototype.forEach.call(selectEl.options, function(opt) {
                        var item = document.createElement('div');
                        item.className = 'v3-custom-select-option' + (opt.value === selectEl.value ? ' is-selected' : '');
                        item.textContent = opt.textContent.trim();
                        item.addEventListener('click', function(e) {
                            e.stopPropagation();
                            wrapper.classList.remove('is-open');
                            if (selectEl.value !== opt.value) {
                                selectEl.value = opt.value;
                                if (window.jQuery) {
                                    window.jQuery(selectEl).trigger('change');
                                } else {
                                    selectEl.dispatchEvent(new Event('change', {
                                        bubbles: true
                                    }));
                                }
                            }
                            rebuildOptions();
                        });
                        menu.appendChild(item);
                    });
                };

                rebuildOptions();
                selectEl.classList.add('v3-native-select-hidden');
                selectEl.parentNode.insertBefore(wrapper, selectEl);
                wrapper.appendChild(trigger);
                wrapper.appendChild(menu);

                trigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    var wasOpen = wrapper.classList.contains('is-open');
                    document.querySelectorAll('.v3-custom-select.is-open').forEach(function(el) {
                        el.classList.remove('is-open');
                    });
                    if (!wasOpen) {
                        rebuildOptions();
                        wrapper.classList.add('is-open');
                    }
                });

                selectEl.addEventListener('change', rebuildOptions);

                if (window.MutationObserver) {
                    new MutationObserver(rebuildOptions).observe(selectEl, {
                        childList: true,
                        subtree: true,
                        attributes: true
                    });
                }
            };

            enhanceSelect(document.getElementById('shop-shipping-country'));
            enhanceSelect(document.getElementById('category'));

            document.addEventListener('click', function() {
                document.querySelectorAll('.v3-custom-select.is-open').forEach(function(el) {
                    el.classList.remove('is-open');
                });
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initV3Dropdowns);
        } else {
            initV3Dropdowns();
        }
    })();
</script>
@endsection