@extends('front-end.layout.main')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/cart-shipping.css') }}?v=5">
<style>
.toggle-discount-link:hover {
    color: #e5b95c !important;
}
.toggle-discount-link .toggle-chevron {
    transition: transform 0.2s ease;
}
.cart_totals .cart-discount th,
.cart_totals .cart-discount td {
    color: #FFC205 !important;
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
                <div class="alert alert-info" style="border-radius: 0; border-left: 4px solid #69794E;">
                    <i class="fas fa-info-circle"></i> You cannot update these quantities because they exceed the package restrictions.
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

<section class="coupon-main">
    <div class="container">
        <div class="coupon-inner">

            @if(Session::has('success'))
            <div class="coupon-wrapper">
                <p class="text-center">{{Session::get('success')}}</p>
            </div>
            @endif

            @if(Session::has('error'))
            <div class="coupon-wrapper" style="border-color:#f59e0b;background:#fffbeb;">
                <p class="text-center" style="color:#b45309;">{{ Session::get('error') }}</p>
            </div>
            @endif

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
                                            <td colspan="6" style="height: 20px; background: #f8f9fa; border-top: 2px solid #e74c3c;"></td>
                                        </tr>
                                    @endif
                                    
                                    <tr data-product-id="{{ $item->product_id }}" 
                                        data-product-type="{{ $item->product_type }}" 
                                        data-is-test-print="{{ $item->is_test_print ?? '0' }}"
                                        @if($is_package == 1) class="package-item" @endif>
                                        <td class="product-remove">
                                            <a href="{{ route('remove-from-cart',['product_id'=>$item->id]) }}"
                                                onclick="return confirm('Are you sure!')">×</a>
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
                                                    <a href="javascript:void(0)" class="toggle-discount-link" id="toggle-promo-btn" style="color: #b8cb8c; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                                                        <i class="fas fa-tag"></i> <span>Have a promo code? Click here to enter</span> <i class="fas fa-chevron-down toggle-chevron" style="font-size: 11px; margin-left: 4px;"></i>
                                                    </a>
                                                    <div id="promo-code-box" style="display: none; margin-top: 10px;">
                                                        <div class="discount-input-group" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                                            <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="Coupon code" style="max-width: 220px; padding: 8px 12px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.25); color: #fff;">
                                                            <button type="button" class="button" id="apply_coupon" style="background-color: #69794E; color: #fff; padding: 9px 18px; border: none; font-weight: 700; cursor: pointer;">Apply Coupon</button>
                                                        </div>
                                                        @if(Session::has('referral_code') && Session::has('coupon'))
                                                            <small style="display: block; color: #b8cb8c; margin-top: 6px; font-size: 12px;">
                                                                <i class="fas fa-info-circle"></i> Note: Promotional codes cannot be combined with an existing affiliate discount.
                                                            </small>
                                                        @endif
                                                        <span class="text-danger coupon-errors d-block mt-1" style="font-size: 13px;"></span>
                                                    </div>
                                                </div>

                                                @if($hasPhysicalItems && !Session::has('gift_card'))
                                                <div class="discount-toggle-item" style="margin-bottom: 15px;">
                                                    <a href="javascript:void(0)" class="toggle-discount-link" id="toggle-giftcard-btn" style="color: #b8cb8c; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                                                        <i class="fas fa-gift"></i> <span>Have an eGift Card / Gift Card? Click here to enter</span> <i class="fas fa-chevron-down toggle-chevron" style="font-size: 11px; margin-left: 4px;"></i>
                                                    </a>
                                                    <div id="giftcard-code-box" style="display: none; margin-top: 10px;">
                                                        <div class="discount-input-group" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                                            <input type="text" name="gift_card_code" class="input-text" id="gift_card_code" value="" placeholder="Gift card code" style="max-width: 220px; padding: 8px 12px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.25); color: #fff;">
                                                            <button type="button" class="button" id="apply_gift_card" style="background-color: #69794E; color: #fff; padding: 9px 18px; border: none; font-weight: 700; cursor: pointer;">Apply Gift Card</button>
                                                        </div>
                                                        <span class="text-danger giftcard-errors d-block mt-1" style="font-size: 13px;"></span>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>

                                            <div class="cart-action-buttons" style="margin-top: 25px; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.12);">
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
                                    <h2>Cart totals</h2>
                                    @if($hasPhysicalItems)
                                    <div style="display: flex; align-items: center; gap: 12px; margin: 0 0 18px; padding: 14px 16px; background: #f5f7fa; border: 1px solid #dbe3ea; border-radius: 8px;">
                                        <span style="display: flex; align-items: center; justify-content: center; width: 38px; height: 38px; flex: 0 0 38px; color: #69794E; background: #fff; border: 1px solid #dbe3ea; border-radius: 50%;">
                                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                        </span>
                                        <span style="min-width: 0; color: #555; line-height: 1.4;">
                                            <small style="display: block; color: #6c757d;">Shipping Destination</small>
                                            <strong style="display: block; color: #222;">{{ $cartCountry->name ?? 'Australia' }}</strong>
                                        </span>
                                        <a href="{{ route('shop-detail') }}" style="margin-left: auto; color: #69794E; font-size: 13px; font-weight: 600; text-decoration: none; white-space: nowrap;">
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
                                            <td>
                                                <div class="rad-btns-box">
                                                    @php
                                                        $order_type = 0;
                                                        if(Session::has('order_type')){
                                                            $order_type = Session::get('order_type');
                                                        }
                                                    @endphp
                                                    <div class="rad-btns">
                                                        <input type="radio" id="cart-shipping" name="order_type" class="orderType" value="0" @if($order_type == 0) checked @endif>
                                                        <label for="c-shipping">Shipping</label>
                                                    </div>
                                                    <div class="rad-btns">
                                                       <input type="radio" id="cart-pickup" name="order_type" class="orderType" value="1" @if($order_type == 1) checked @endif>
                                                        <label for="c-pickup">Pickup</label>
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
                                            <th style="color: #FFC205 !important; font-weight: 600; padding: 6px 0; vertical-align: middle;">
                                                Coupon: {{ is_array($CartTotal['coupon_code'] ?? null) ? ($CartTotal['coupon_code']['code'] ?? '') : ($CartTotal['coupon_code'] ?? '') }} discount
                                            </th>
                                            <td data-title="Coupon discount" style="white-space: nowrap !important; text-align: right; vertical-align: middle; padding: 6px 0;">
                                                <span style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 8px; white-space: nowrap; color: #FFC205 !important; font-weight: 600;">
                                                    <span>-${{ number_format($CartTotal['coupon_discount'], 2) }}</span>
                                                    <a class="reset-coupon" href="{{ route('reset-coupon') }}" onclick="return confirm('Are you sure you want to remove this discount?')" title="Remove Discount" style="margin: 0; display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px; font-size: 11px; line-height: 1; color: #ef4444; border: 1px solid #ef4444; border-radius: 50%; text-decoration: none;">×</a>
                                                </span>
                                            </td>
                                        </tr>
                                        @endif

                                        @if(Auth::check() && !empty(Auth::user()) && Auth::user()->role == 'affiliate' && !empty($affiliate_sales) && $affiliate_sales->total_shutter_points >= 500 && (Session::get('shutter_point') == '1' || (isset($cart) && $cart->shutter_point == '1')))
                                        <tr class="cart-discount shutter-point-discount">
                                            <th style="color: #FFC205 !important; font-weight: 600; padding: 6px 0; vertical-align: middle;">
                                                Shutter Points: -{{ $affiliate_sales->total_shutter_points }} (${{ $affiliate_sales->total_commission }})
                                            </th>
                                            <td data-title="Shutter Points discount" style="white-space: nowrap !important; text-align: right; vertical-align: middle; padding: 6px 0;">
                                                <span style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 8px; white-space: nowrap; color: #FFC205 !important; font-weight: 600;">
                                                    <span>-${{ number_format($affiliate_sales->total_commission, 2) }}</span>
                                                </span>
                                            </td>
                                        </tr>
                                        @endif

                                        @if(Session::has('gift_card') && !empty($CartTotal['gift_card_code']))
                                        <tr class="cart-discount gift-card-discount">
                                            <th style="color: #FFC205 !important; font-weight: 600; padding: 6px 0; vertical-align: middle;">Gift Card: {{ $CartTotal['gift_card_code'] }}</th>
                                            <td data-title="Gift Card" style="white-space: nowrap !important; text-align: right; vertical-align: middle; padding: 6px 0;">
                                                <span style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 8px; white-space: nowrap; color: #FFC205 !important; font-weight: 600;">
                                                    <span>-${{ number_format($CartTotal['gift_card_discount'], 2) }}</span>
                                                    <a class="reset-coupon" href="{{ route('reset-gift-card') }}" onclick="return confirm('Are you sure you want to remove this gift card?')" title="Remove Gift Card" style="margin: 0; display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px; font-size: 11px; line-height: 1; color: #ef4444; border: 1px solid #ef4444; border-radius: 50%; text-decoration: none;">×</a>
                                                </span>
                                            </td>
                                        </tr>
                                        @endif


                                        @if($hasPhysicalItems && $shipping->status == "1")
                                        <tr class="shipping-section">
                                            {{-- <th></th> --}}
                                            <td>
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
</section>

<style>
  #ImgViewer .modal-dialog {
    width: fit-content !important;
    max-width: 92vw !important;
    margin: 1.5rem auto !important;
  }
  #ImgViewer .modal-content {
    width: fit-content;
    max-width: 92vw;
    margin: 0 auto;
    background: #161616;
    border: 1px solid #363636;
    border-radius: 6px;
    position: relative;
    overflow: visible;
  }
  #ImgViewer .modal-header {
    border: 0 !important;
    padding: 0 !important;
    min-height: 0 !important;
  }
  #ImgViewer #modal-close {
    position: absolute;
    top: -12px;
    right: -12px;
    z-index: 10;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #FFC205 !important;
    color: #111111 !important;
    border: 2px solid #161616 !important;
    opacity: 1 !important;
    font-size: 20px;
    font-weight: 700;
    line-height: 24px;
    text-align: center;
    padding: 0;
    margin: 0;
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
    max-width: 86vw;
    max-height: 78vh;
    width: auto;
    height: auto;
    object-fit: contain;
    display: block;
    margin: 0 auto;
    border-radius: 3px;
  }
</style>
<div id="ImgViewer" class="modal fade" role="dialog">
    <div class="modal-dialog">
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
            alert('Please wait until shipping options finish loading before checkout.');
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
                            location.reload();
                        }
                    });
            });
        });

        $("#clear_cart, #clear_cart_top").on('click', function () {
            if (!confirm('Are you sure you want to clear your cart?')) {
                return;
            }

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
                        location.reload();
                    }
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
