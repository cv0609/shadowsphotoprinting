@extends('front-end.layout.main')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}?v=8">
@endsection
@section('content')
@php
    $CartService = app(App\Services\CartService::class);
    $order_type = 0;
    if(Session::has('order_type')){
        $order_type = Session::get('order_type');
        if($order_type != 0){
            $CartTotal['shippingCharge'] = 0;
        }
    }

    $billingCountry = $shoppingCountry;
    $shippingCountry = $shoppingCountry;
    $billingState = isset($user_address) && $user_address ? $user_address->state : '';
    $shippingState = isset($user_address) && $user_address ? $user_address->ship_state : '';

    $parseCheckoutProductTitle = function (?string $title): array {
        $title = trim((string) $title);
        if ($title === '') {
            return ['base' => '', 'option' => null];
        }

        if (preg_match('/^(.*?)(?:\s*[–—\-]\s*|\s+)(with\s+4mm\s+white\s+border)\s*$/iu', $title, $matches)) {
            return [
                'base' => trim(preg_replace('/\s+/', ' ', $matches[1])),
                'option' => 'With 4mm White Border',
            ];
        }

        return ['base' => $title, 'option' => null];
    };

    $hasPhysicalItems = $cart && $cart->items && $cart->items->contains(function ($item) {
        return $item->product_type !== 'gift_card';
    });
@endphp

<section class="coupon-main">
    <div class="container">
        <div class="coupon-inner">
            <div class="billing-row">
                <div class="row">
                    @if(Session::has('error'))
                      <p class="alert alert-danger text-center w-100">{{ Session::get('error') }}</p>
                    @endif

                    <div class="col-lg-6">
                        <div class="woocommerce-billing-fields">
                            <h3>Billing details</h3>
                            <div class="fields__field-wrapper">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <p class="form-row">
                                            <label>First name * </label>

                                            <input type="text" name="name" value="{{ isset($user_address) && !empty($user_address->fname) ? $user_address->fname : '' }}" id="fname" placeholder="John">

                                        </p>
                                    </div>
                                    <div class="col-lg-6">
                                        <p class="form-row">
                                            <label>Last name *
                                            </label>
                                            <input type="text" name="lname" id="lname" value="{{ isset($user_address) && !empty($user_address->lname) ? $user_address->lname : '' }}" placeholder="Smith">
                                        </p>
                                    </div>
                                </div>
                                <p class="form-row">
                                    <label>Company name (optional) </label>
                                    <input type="text" name="company_name" id="company_name" value="{{ isset($user_address) && !empty($user_address->company_name) ? $user_address->company_name : '' }}" placeholder="Example">
                                </p>
                                <p class="form-row">
                                    <label>Country / Region *
                                    </label>
                                    <select class="form-control checkout-country" id="billing_country" name="billing_country" data-state-select="#state" data-state-input="#state_region" disabled>
                                        @foreach ($addressCountries as $country)
                                            <option value="{{ $country->code }}" {{ $billingCountry->code === $country->code ? 'selected' : '' }}>
                                                {{ $country->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </p>
                                <p class="form-row">
                                    <label> Street address *
                                    </label>
                                    <input type="text" name="street1" id="street1"
                                        placeholder="House number and street name" value="{{ isset($user_address) && !empty($user_address->street1) ? $user_address->street1 : '' }}">
                                    <input type="text" name="street2" id="street2"
                                        placeholder="Apartment, suite, unit, etc. (optional)" value="{{ isset($user_address) && !empty($user_address->street2) ? $user_address->street2 : '' }}">
                                </p>
                                <p class="form-row">
                                    <label> Suburb * </label>
                                    <input type="text" name="suburb" id="suburb" placeholder="" value="{{ isset($user_address) && !empty($user_address->suburb) ? $user_address->suburb : '' }}">
                                </p>

                                <p class="form-row">
                                    <label>State / Region</label>
                                    <select class="form-control" id="state" name="state">
                                        <option value="">State</option>
                                        @foreach ($billingCountry->states as $state)
                                            <option value="{{ $state->id }}" {{ $billingState == $state->name ? 'selected' : '' }}>{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" id="state_region" value="{{ $billingState }}" placeholder="Enter state or region" style="display: none;">
                                </p>
                                
                                <p class="form-row">
                                    <label> Postcode *
                                    </label>
                                    <input type="number" name="postcode" id="postcode" value="{{ isset($user_address) && !empty($user_address->postcode) ? $user_address->postcode : '' }}">
                                </p>
                                <p class="form-row">
                                    <label> Phone *
                                    </label>
                                    <input type="tel" inputmode="tel" name="phone" id="phone" value="{{ isset($user_address) && !empty($user_address->phone) ? $user_address->phone : '' }}" placeholder="e.g. 0412 345 678" maxlength="20">
                                </p>
                                <p class="form-row">
                                    <label> Email address *
                                    </label>
                                    <input type="email" name="email" id="email" value="{{ isset($user_address) && !empty($user_address->email) ? $user_address->email : '' }}">
                                </p>
                                @if(!Auth::check())
                                    <p class="form-row">
                                        <label> Account username * </label>
                                        <input type="text" name="username" id="username" placeholder="Username" value="{{ isset($user_address) && !empty($user_address->username) ? $user_address->username : '' }}">
                                    </p>
                                    <p class="form-row">
                                        <label> Create account password *
                                        </label>
                                        <input type="password" name="password" id="password" placeholder="Password" value="{{ isset($user_address) && !empty($user_address->password) ? $user_address->password : '' }}">
                                    </p>
                                @endif

                            </div>
                            @if($hasPhysicalItems)
                            <div class="Ship-field">
                                <div class="ship-to-different">
                                    <label class="checkout-ship-toggle" for="shipcheckbox">
                                        <input type="checkbox" id="shipcheckbox">
                                        <span class="checkout-ship-box" aria-hidden="true">
                                            <i class="fas fa-check"></i>
                                        </span>
                                        <span class="checkout-ship-text">Ship to a different address?</span>
                                    </label>
                                    <div class="fields__field-_gangast" id="dvPassport">
                                        <div class="fields__field-wrapper">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <p class="form-row">
                                                        <label>First name * </label>
                                                        <input type="text" name="ship_fname" id="ship_fname" placeholder="john" value="{{ isset($user_address) && !empty($user_address->ship_fname) ? $user_address->ship_fname : '' }}">
                                                    </p>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="form-row">
                                                        <label>Last name *
                                                        </label>
                                                        <input type="text" name="ship_lname" id="ship_lname" placeholder="Smith" value="{{ isset($user_address) && !empty($user_address->ship_lname) ? $user_address->ship_lname : '' }}">
                                                    </p>
                                                </div>
                                            </div>
                                            <p class="form-row">
                                                <label>Company name (optional) </label>
                                                <input type="text" name="ship_company" id="ship_company" placeholder="Example" value="{{ isset($user_address) && !empty($user_address->ship_company) ? $user_address->ship_company : '' }}">
                                            </p>
                                            <p class="form-row">
                                                <label>Country / Region *
                                                </label>
                                                <select class="form-control checkout-country" id="shipping_country" name="shipping_country" data-state-select="#ship_state" data-state-input="#ship_state_region" disabled>
                                                    @foreach ($addressCountries as $country)
                                                        <option value="{{ $country->code }}" {{ $shippingCountry->code === $country->code ? 'selected' : '' }}>
                                                            {{ $country->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </p>
                                            <p class="form-row">
                                                <label> Street address *
                                                </label>
                                                <input type="text" name="ship_street1"
                                                    placeholder="House number and street name " id="ship_street1" value="{{ isset($user_address) && !empty($user_address->ship_street1) ? $user_address->ship_street1 : '' }}">
                                                <input type="text" name="ship_street2"
                                                    placeholder="Apartment, suite, unit, etc. (optional) " id="ship_street2" value="{{ isset($user_address) && !empty($user_address->ship_street2) ? $user_address->ship_street2 : '' }}">
                                            </p>
                                            <p class="form-row">
                                                <label> Suburb * </label>
                                                <input type="text" name="ship_suburb" placeholder="" id="ship_suburb" value="{{ isset($user_address) && !empty($user_address->ship_suburb) ? $user_address->ship_suburb : '' }}">
                                            </p>


                                            <p class="form-row">
                                                <label>State / Region</label>
                                                <select class="form-control" id="ship_state" name="ship_state" >
                                                    <option value="">State</option>
                                                    @foreach ($shippingCountry->states as $state)
                                                      <option value="{{ $state->id }}" {{ $shippingState == $state->name ? 'selected' : '' }}>{{ $state->name }}</option>
                                                    @endforeach

                                                </select>
                                                <input type="text" id="ship_state_region" value="{{ $shippingState }}" placeholder="Enter state or region" style="display: none;">

                                            </p>
                                            <p class="form-row">
                                                <label> Postcode *
                                                </label>
                                                <input type="number" name="ship_postcode" id="ship_postcode" value="{{ isset($user_address) && !empty($user_address->ship_postcode) ? $user_address->ship_postcode : '' }}">
                                            </p>


                                        </div>
                                    </div>
                                    <div class="order-notes">
                                        <p class="form-row">
                                            <label>Order notes (optional) </label>
                                            <textarea name="order_comments" id="order_comments" class="input-text "
                                                placeholder="Notes about your order, e.g. special notes for delivery."
                                                rows="2" cols=""></textarea>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="woocommerce-billing-fields">

                            <div class="checkout-order-summary">
                            <h3>Your order</h3>

                            @if($hasPhysicalItems)
                            <div class="checkout-country-bar">
                                <span class="icon" aria-hidden="true">
                                    <i class="fas fa-map-marker-alt"></i>
                                </span>
                                <span>
                                    <small>Shipping Country</small>
                                    <strong>{{ $shoppingCountry->name ?? 'Australia' }}</strong>
                                </span>
                                <a href="{{ route('shop-detail') }}">Change</a>
                            </div>
                            @endif

                            @php
                                // Check if there are any non-package items in the cart
                                $has_non_package_items = $cart->items->where('is_package', '!=', 1)->count() > 0;
                                $has_package_items = $cart->items->where('is_package', 1)->count() > 0;

                                $isPickupOrder = (int) $order_type === 1;
                                $selectedShipping = session('selected_shipping');
                                $serviceLabels = [
                                    'snail_mail' => 'Standard',
                                    'express' => 'Express',
                                    'mixed' => 'Mixed',
                                ];
                                $serviceEta = [
                                    'snail_mail' => 'Regular delivery',
                                    'express' => 'Priority delivery',
                                    'mixed' => 'Mixed delivery',
                                ];
                                $shippingMethod = null;
                                $shippingMethodKey = null;
                                $methodDetails = [];

                                if (!$isPickupOrder && !empty($selectedShipping['category_selections']) && is_array($selectedShipping['category_selections'])) {
                                    $servicesUsed = [];
                                    foreach ($selectedShipping['category_selections'] as $selection) {
                                        $serviceKey = $selection['service'] ?? null;
                                        if (!$serviceKey) {
                                            continue;
                                        }
                                        $servicesUsed[$serviceKey] = true;
                                        $label = $serviceLabels[$serviceKey] ?? ucwords(str_replace('_', ' ', $serviceKey));
                                        $price = isset($selection['price']) ? number_format((float) $selection['price'], 2) : null;
                                        $methodDetails[] = $price !== null ? "{$label} — \${$price}" : $label;
                                    }
                                    $serviceKeys = array_keys($servicesUsed);
                                    if (count($serviceKeys) === 1) {
                                        $shippingMethodKey = $serviceKeys[0];
                                        $shippingMethod = $serviceLabels[$shippingMethodKey] ?? ucwords(str_replace('_', ' ', $shippingMethodKey));
                                    } elseif (count($serviceKeys) > 1) {
                                        $shippingMethodKey = 'mixed';
                                        $shippingMethod = 'Mixed';
                                    }
                                }

                                if (!$isPickupOrder && !$shippingMethod && !empty($selectedShipping['service'])) {
                                    $shippingMethodKey = $selectedShipping['service'];
                                    $shippingMethod = $serviceLabels[$shippingMethodKey]
                                        ?? ucwords(str_replace('_', ' ', $shippingMethodKey));
                                }

                                $deliveryEta = $serviceEta[$shippingMethodKey] ?? null;
                                if (!$hasPhysicalItems) {
                                    $deliverySummary = 'Digital Delivery (eGift Card sent via Email)';
                                    $deliveryPriceLabel = 'FREE';
                                } else {
                                    $deliverySummary = $isPickupOrder
                                        ? 'Store Pickup'
                                        : trim('Shipping' . ($shippingMethod ? ' • ' . $shippingMethod : '') . ($deliveryEta ? ' (' . $deliveryEta . ')' : ''));
                                    $deliveryPriceLabel = $isPickupOrder
                                        ? 'FREE'
                                        : '$' . number_format((float) ($CartTotal['shippingCharge'] ?? 0), 2);
                                }
                            @endphp

                            <div class="order_review checkout-order-card">
                                <table class="shop_table ">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>
                                                @if($has_package_items && !$has_non_package_items)
                                                    Items
                                                @else
                                                    Items
                                                @endif
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            // Group items by package
                                            $package_groups = [];
                                            $normal_items = [];
                                            
                                            foreach ($cart->items as $item) {
                                        $is_package = isset($item->is_package) && !empty($item->is_package) && ($item->is_package == 1) ? 1 : 0;

                                                if($is_package == 1) {
                                            $package_product_id = $item->package_product_id;
                                                    if(!isset($package_groups[$package_product_id])) {
                                                        $package_groups[$package_product_id] = [
                                                            'package' => $CartService->getPackageProductDetails($package_product_id),
                                                            'items' => []
                                                        ];
                                                    }
                                                    $package_groups[$package_product_id]['items'][] = $item;
                                                } else {
                                                    $normal_items[] = $item;
                                                }
                                            }
                                        @endphp

                                        {{-- Display package groups --}}
                                        @foreach($package_groups as $package_id => $package_group)
                                            @php
                                                $package = $package_group['package'];
                                                $package_items = $package_group['items'];
                                                $package_total_price = $package ? $package->product_price : 0;
                                            @endphp
                                            
                                            {{-- Show package header for all packages --}}
                                            <tr class="package-header">
                                                <td colspan="2">
                                                    <strong>{{ $package ? $package->product_title : 'Package Not Found' }} - ${{ number_format($package_total_price, 2) }}</strong>
                                                </td>
                                            </tr>
                                            
                                            {{-- Show package items --}}
                                            @foreach($package_items as $item)
                                                @php
                                                    $product_detail = $CartService->getProductDetailsByType($item->product_id, $item->product_type);
                                                @endphp
                                                
                                                <tr>
                                                    <td>
                                                        @php
                                                            $rawTitle = ($item->product_type == 'gift_card' || $item->product_type == 'photo_for_sale' || $item->product_type == 'hand_craft')
                                                                ? ($product_detail->product_title ?? '')
                                                                : ($item->product->product_title ?? '');
                                                            $parsedTitle = in_array($item->product_type, ['gift_card', 'photo_for_sale', 'hand_craft'], true)
                                                                ? ['base' => $rawTitle, 'option' => null]
                                                                : $parseCheckoutProductTitle($rawTitle);
                                                        @endphp
                                                        {{ $parsedTitle['base'] }}
                                                        @if($parsedTitle['option'])
                                                            <span class="checkout-product-option">— {{ $parsedTitle['option'] }} × {{ $item->quantity }}</span>
                                                        @else
                                                            &nbsp; <strong>×&nbsp;{{ $item->quantity }}</strong>
                                                        @endif
                                                        
                                                        {{-- Show package name in small text if multiple packages --}}
                                                        @if(count($package_groups) > 1)
                                                            <br><small style="color: #FFC205;">Package: {{ $package->product_title }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{-- All package items show "Items" text --}}
                                                        <span>Items</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endforeach

                                        {{-- Display normal items (non-package) --}}
                                        @foreach($normal_items as $item)
                                            @php
                                                $product_detail = $CartService->getProductDetailsByType($item->product_id, $item->product_type);
                                                $productSalePrice = $CartService->getProductSalePrice($item->product_id);
                                            @endphp
                                            
                                            <tr>
                                            <td>
                                                @php
                                                    $rawTitle = ($item->product_type == 'gift_card' || $item->product_type == 'photo_for_sale' || $item->product_type == 'hand_craft')
                                                        ? ($product_detail->product_title ?? '')
                                                        : ($item->product->product_title ?? '');
                                                    $parsedTitle = in_array($item->product_type, ['gift_card', 'photo_for_sale', 'hand_craft'], true)
                                                        ? ['base' => $rawTitle, 'option' => null]
                                                        : $parseCheckoutProductTitle($rawTitle);
                                                    $displayQty = (isset($item->is_test_print) && ($item->is_test_print == '1'))
                                                        ? ($item->test_print_qty ?? $item->quantity)
                                                        : $item->quantity;
                                                @endphp
                                                {{ $parsedTitle['base'] }}
                                                @if($parsedTitle['option'])
                                                    <span class="checkout-product-option">— {{ $parsedTitle['option'] }} × {{ $displayQty }}</span>
                                                @else
                                                    &nbsp; <strong>×&nbsp;{{ $displayQty }}</strong>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    if ($item->product_type == 'gift_card' || $item->product_type == 'photo_for_sale' || $item->product_type == 'hand_craft') {
                                                        $itemPriceVal = number_format($item->quantity * $item->product_price, 2);
                                                    } else {
                                                        if (isset($item->is_test_print) && ($item->is_test_print == '1')) {
                                                            $itemPriceVal = number_format($item->test_print_qty * $item->test_print_price, 2);
                                                        } else {
                                                            $itemPriceVal = isset($productSalePrice) && !empty($productSalePrice) 
                                                                ? number_format($item->quantity * $productSalePrice, 2) 
                                                                : number_format($item->quantity * $item->product->product_price, 2);
                                                        }
                                                    }
                                                @endphp
                                                <span><bdi><span>$</span>{{ $itemPriceVal }}</bdi></span>
                                            </td>
                                        </tr>
                                       @endforeach
                                    </tbody>
                                    <tfoot>

                                        <tr class="summary-divider">
                                            <th>Subtotal</th>
                                            <td><span><bdi><span>$</span>{{ number_format($CartTotal['subtotal'],2) }}</bdi></span> </td>
                                        </tr>
                                        @if(Session::has('coupon'))
                                        <tr class="coupon-row">
                                            <th>Coupon: {{ is_array($CartTotal['coupon_code'] ?? null) ? ($CartTotal['coupon_code']['code'] ?? '') : ($CartTotal['coupon_code'] ?? '') }}</th>
                                            <td>-${{ number_format($CartTotal['coupon_discount'], 2) }}</td>
                                        </tr>
                                        @endif

                                        @if(Session::has('gift_card') && !empty($CartTotal['gift_card_code']))
                                        <tr class="giftcard-row">
                                            <th>Gift Card: {{ $CartTotal['gift_card_code'] }}</th>
                                            <td>-${{ number_format($CartTotal['gift_card_discount'], 2) }}</td>
                                        </tr>
                                        @endif

                                        @if($cart->shutter_point == '1')
                                        <tr>
                                            <th>Shutter Point:</th>
                                            <td>- {{ $affiliate_sales->total_shutter_points }} (${{ $affiliate_sales->total_commission }})</td>
                                        </tr>
                                        @endif

                                        @if($isPickupOrder || ($hasPhysicalItems && $shipping && (string) $shipping->status === '1') || !$hasPhysicalItems)
                                        <tr>
                                            <td colspan="2" style="padding: 8px 0 4px !important;">
                                                <div class="checkout-delivery-card" id="checkout-delivery-card">
                                                    <button type="button" class="checkout-delivery-head" id="checkout-delivery-toggle" aria-expanded="true" aria-controls="checkout-delivery-body">
                                                        <span class="icon" aria-hidden="true">
                                                            <i class="fas {{ !$hasPhysicalItems ? 'fa-envelope' : ($isPickupOrder ? 'fa-store' : 'fa-truck') }}"></i>
                                                        </span>
                                                        <span class="title">Delivery</span>
                                                        <span class="chevron" aria-hidden="true"><i class="fas fa-chevron-up"></i></span>
                                                    </button>
                                                    <div class="checkout-delivery-body" id="checkout-delivery-body">
                                                        <div>
                                                            <span class="label">{{ $deliverySummary }}</span>
                                                            @if(!$isPickupOrder && count($methodDetails) > 1)
                                                                <span class="meta">{{ implode(' · ', $methodDetails) }}</span>
                                                            @endif
                                                        </div>
                                                        <span class="price">{{ $deliveryPriceLabel }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endif

                                        <input type="hidden" name="shipping_charge" id="shipping_charge" value="{{ number_format($isPickupOrder ? 0 : ($CartTotal['shippingCharge'] ?? 0), 2) }}">
                                        <input type="hidden" name="customer_order_type" id="customer_order_type" value="{{$order_type}}">
                                    </tfoot>
                                </table>
                            </div>

                            <div class="checkout-order-total">
                                <span class="label">Total</span>
                                <span class="amount">${{ number_format($CartTotal['total'], 2) }}</span>
                            </div>
                            <input type="hidden" id="total_amount" value="{{ number_format($CartTotal['total'],2) }}">

                            @if($CartTotal['total'] > 0)
                            <div style="margin-bottom: 12px;">
                                                <div class="afterpay-4-payment">
                                                    <span>or 4 payments as low as ${{ number_format(($CartTotal['total'])/4,2) }} with </span>
                                                    <div class="after-pay-modal afterpayButton">
                                                    <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet" width="98" height="36" class="compact-badge-logo" viewBox="0 0 100 21">
                                                        <path class="afterpay-logo-badge-background" fill="#b2fce4" d="M89.85 20.92h-78.9a10.42 10.42 0 110-20.82h78.89a10.42 10.42 0 010 20.83v-.01z"></path>
                                                        <g class="afterpay-logo-badge-lockup">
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
                                                </div>
                            </div>
                            @endif

                            </div>

                                <div class="mt-4 mb-3 dyp-discovery-box" style="background: #0f0f0f; border: 1px solid #333333; border-radius: 6px; padding: 14px 16px;">
                                    <label for="how_did_you_hear" style="display: block; font-weight: 600; color: #FFC205; margin-bottom: 8px; font-size: 14px;">
                                        How did you hear about us, or have you ordered from us before? <span style="color: #9ca3af; font-weight: 400;">(Optional)</span>
                                    </label>
                                    <select id="how_did_you_hear" name="how_did_you_hear" class="form-control" style="background: #000000; color: #ffffff; border: 1px solid #444444; border-radius: 6px; height: 44px; padding: 8px 12px; color-scheme: dark;">
                                        <option value="" style="background: #161616; color: #cbd5e1;">-- Please select (optional) --</option>
                                        <option value="Returning customer" style="background: #161616; color: #ffffff;">Returning customer</option>
                                        <option value="Google search" style="background: #161616; color: #ffffff;">Google search</option>
                                        <option value="Facebook" style="background: #161616; color: #ffffff;">Facebook</option>
                                        <option value="Instagram" style="background: #161616; color: #ffffff;">Instagram</option>
                                        <option value="Scrapbooking or photography group" style="background: #161616; color: #ffffff;">Scrapbooking or photography group</option>
                                        <option value="Recommendation from family or friends" style="background: #161616; color: #ffffff;">Recommendation from family or friends</option>
                                        <option value="ChatGPT or another AI assistant" style="background: #161616; color: #ffffff;">ChatGPT or another AI assistant</option>
                                        <option value="Shadows Monthly newsletter" style="background: #161616; color: #ffffff;">Shadows Monthly newsletter</option>
                                        <option value="Visited the community gallery" style="background: #161616; color: #ffffff;">Visited the community gallery</option>
                                        <option value="Other" style="background: #161616; color: #ffffff;">Other</option>
                                    </select>
                                    <div id="how_did_you_hear_other_wrap" style="display: none; margin-top: 10px;">
                                        <input type="text" id="how_did_you_hear_other" name="how_did_you_hear_other" maxlength="150" placeholder="Please specify (optional)" class="form-control" style="background: #000000; color: #ffffff; border: 1px solid #444444; border-radius: 6px; height: 42px; padding: 8px 12px;" />
                                    </div>
                                </div>

                                @if($CartTotal['total'] > 0)

                                    <div class="mt-5">
                                    <h3 class="mb-4">Select Payment Method</h3>
                                        <div class="row">
                                            @if(env('STRIPE') == true)
                                            <div class="col-md-6">
                                                <label class="payment-option active-payment" for="stripeId">
                                                    <input type="radio" name="payment" id="stripeId" value="stripe" checked>
                                                    <!-- <i class="fab fa-cc-stripe"></i> -->
                                                    <i class="fas fa-credit-card"></i>
                                                    <span>Stripe</span>
                                                </label>
                                            </div>
                                            @endif

                                            @if(env('AFFTERPAY') == true)
                                            <div class="col-md-6">
                                                <label class="payment-option active-payment" for="afterpayId">
                                                    <input type="radio" name="payment" id="afterpayId" value="afterpay">
                                                    <img src="{{asset('assets/images/favicon.ico')}}" alt="" class="afterPayIcon">
                                                    <span>Afterpay</span>
                                                </label>
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                @endif

                                <div id="payment">
                                    <form id="payment-form">
                                        @if($CartTotal['total'] > 0)
                                        <div class="payment_methods stripe-details">
                                            <ul>
                                            {{-- @if(env('STRIPE') == true)      --}}
                                                <li>
                                                    <label for=""> Credit Card (Stripe) </label>
                                                    <p>Pay with your credit card via Stripe.</p><br>
                                                    <span id="stripe-error"></span>
                                                    <div class="payment_form-wrap">
                                                        <div class="form-group">
                                                            <label>Card Number</label>
                                                            <div id="card-number-element"></div>
                                                            <div id="card-number-errors" role="alert"></div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Expiration Date</label>
                                                            <div id="card-expiry-element"></div>
                                                            <div id="card-expiry-errors" role="alert"></div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>CVC Number</label>
                                                            <div id="card-cvc-element"></div>
                                                            <div id="card-cvc-errors" role="alert"></div>
                                                        </div>
                                                    </div>
                                                </li>
                                                {{-- @endif --}}
                                            </ul>
                                        </div>
                                        @endif
                                    <div class="experience-throughout">
                                        <p id="afterPayError"></p>
                                        {{-- <p>Your personal data will be used to process your order, support your
                                            experience throughout this website, and for other purposes described
                                            in our privacy policy.</p> --}}
                                        <div class="place-order" id="place-order-btn">
                                            <button type="submit" id="submit"> Place order </button>
                                        </div>
                                        <div class="loader-order d-none" id="loader-order-btn">
                                            <button type="button" disabled="disabled"> <img src="{{asset('assets/images/loader.gif')}}"> </button>
                                        </div>
                                    </div>
                                </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
@endsection
@section('scripts')


<script>

    $(document).ready(function() {
        var addressCountryStates = @json($addressCountryStates);

        function updateStateField($countrySelect, preserveValue) {
            var states = addressCountryStates[$countrySelect.val()] || [];
            var $stateSelect = $($countrySelect.data('state-select'));
            var $stateInput = $($countrySelect.data('state-input'));
            var selectedState = preserveValue ? $stateSelect.val() : '';

            if (states.length > 0) {
                $stateSelect.empty().append($('<option>', { value: '', text: 'State' }));
                states.forEach(function(state) {
                    $stateSelect.append($('<option>', {
                        value: state.id,
                        text: state.name,
                        selected: String(state.id) === String(selectedState)
                    }));
                });
                $stateInput.hide();
                $stateSelect.show();
            } else {
                $stateSelect.hide();
                $stateInput.show();
                if (!preserveValue) {
                    $stateInput.val('');
                }
            }
        }

        $('.checkout-country').each(function() {
            updateStateField($(this), true);
        }).on('change', function() {
            updateStateField($(this), false);
        });

        if ($('#afterpayId').is(':checked')) {
            $('.stripe-details').hide();
        }
        $('input[name="payment"]').on('change', function() {
            if ($('#stripeId').is(':checked')) {
                $('.stripe-details').show();
            } else if ($('#afterpayId').is(':checked')) {
                $('.stripe-details').hide();
            }
        });

        $('#how_did_you_hear').on('change', function() {
            if ($(this).val() === 'Other') {
                $('#how_did_you_hear_other_wrap').slideDown(150);
            } else {
                $('#how_did_you_hear_other_wrap').slideUp(150);
                $('#how_did_you_hear_other').val('');
            }
        });

        // Only allow numbers and valid phone characters in phone field
        $(document).on('input', '#phone', function() {
            this.value = this.value.replace(/[^0-9+\s\-()]/g, '');
        });
    });

    var order_cart_total = {{$CartTotal['total']}};


    var authcheck = "{{Auth::check()}}";

    if(order_cart_total > 0){
        var stripe = Stripe("{{ env('STRIPE_KEY') }}");
        
        var elements = stripe.elements();
        var style =  {
            base: {
            iconColor: '#666EE8',
            color: '#000',
            lineHeight: '40px',
            fontWeight: 300,
            fontFamily: 'Helvetica Neue',
            fontSize: '15px',
            padding:'10px',
            background:'red',
    
            '::placeholder': {
                color: '#CFD7E0',
            },
            },
        }
        var cardNumber = elements.create('cardNumber', {style: style});
        cardNumber.mount('#card-number-element');
    
        var cardExpiry = elements.create('cardExpiry', {style: style});
        cardExpiry.mount('#card-expiry-element');
    
        var cardCvc = elements.create('cardCvc', {style: style});
        cardCvc.mount('#card-cvc-element');
    }
    

    var form = document.getElementById('payment-form');
    var isPlacingOrder = false;

    function lockPlaceOrder() {
        isPlacingOrder = true;
        $('#submit').prop('disabled', true);
        $('#place-order-btn').addClass('d-none');
        $('#loader-order-btn').removeClass('d-none');
    }

    function unlockPlaceOrder() {
        isPlacingOrder = false;
        $('#submit').prop('disabled', false);
        $('#place-order-btn').removeClass('d-none');
        $('#loader-order-btn').addClass('d-none');
    }

    function stopLoaderKeepLocked() {
        isPlacingOrder = true;
        $('#submit').prop('disabled', true);
        $('#place-order-btn').addClass('d-none');
        $('#loader-order-btn').addClass('d-none');
    }

    form.addEventListener('submit', function(event) {
        event.preventDefault();
        event.stopPropagation();

        // Prevent double-click / multiple submissions while request is in progress
        if (isPlacingOrder) {
            return;
        }

        // Show loader immediately so user cannot click again during delay
        lockPlaceOrder();

        $('.error-message').remove();

        var isShippingAddress = false;

        var fname = $('#fname').val();
        var lname = $('#lname').val();
        var street1 = $('#street1').val();
        var street2 = $('#street2').val();
        var country_code = $('#billing_country').val();
        var state = $('#state').is(':visible') ? $('#state').val() : $('#state_region').val();
        var postcode = $('#postcode').val();
        var phone = $('#phone').val();
        var suburb = $('#suburb').val();
        var email = $('#email').val();
        var username = $('#username').val();
        var shipping_charge = $('#shipping_charge').val();
        var total_amount = $('#total_amount').val();
        var customer_order_type = $('#customer_order_type').val();
        var how_did_you_hear = $('#how_did_you_hear').val() || '';
        if (how_did_you_hear === 'Other') {
            var otherText = ($('#how_did_you_hear_other').val() || '').trim();
            if (otherText !== '') {
                how_did_you_hear = ('Other: ' + otherText).substring(0, 191);
            }
        }
        
        
        
        var password = $('#password').val();
        var company_name = $('#company_name').val();

        if ($('#shipcheckbox').is(':checked')) {
            var ship_fname = $('#ship_fname').val();
            var ship_lname = $('#ship_lname').val();
            var ship_company = $('#ship_company').val();
            var ship_street1 = $('#ship_street1').val();
            var ship_street2 = $('#ship_street2').val();
            var ship_suburb = $('#ship_suburb').val();
            var ship_country_code = $('#shipping_country').val();
            var ship_state = $('#ship_state').is(':visible') ? $('#ship_state').val() : $('#ship_state_region').val();
            var ship_postcode = $('#ship_postcode').val();
            var order_comments = $('#order_comments').val();
            isShippingAddress = true;
        }

        $('#stripe-error').text('');

        var isValid = true;

        var requiredFields = ['#fname', '#lname', '#street1', '#postcode', '#email', '#suburb', '#phone'];

        if (!authcheck) {
            requiredFields = requiredFields.concat(['#username', '#password']);
        }

        requiredFields.forEach(function(field) {
            var $field = $(field);
            if ($field.val().trim() === '') {
                isValid = false;
                $field.after('<span class="error-message" style="color: red;">This field is required.</span>');
            }
        });

        // Phone format validation (reject text / gibberish, require minimum 8 digits)
        var phoneVal = $('#phone').val().trim();
        if (phoneVal !== '') {
            var digitCount = (phoneVal.match(/\d/g) || []).length;
            var phoneRegex = /^[+]?[(]?[0-9]{1,4}[)]?[-\s./0-9]*$/;
            if (!phoneRegex.test(phoneVal) || digitCount < 8 || digitCount > 15) {
                isValid = false;
                $('#phone').next('.error-message').remove();
                $('#phone').after('<span class="error-message" style="color: red;">Please enter a valid phone number.</span>');
            }
        }

        // Shipping address validation if checkbox is checked
        if ($('#shipcheckbox').is(':checked')) {
            var shipRequiredFields = ['#ship_fname', '#ship_lname', '#ship_street1', '#ship_postcode','#ship_suburb'];
            shipRequiredFields.forEach(function(field) {
                var $field = $(field);
                if ($field.val().trim() === '') {
                    isValid = false;
                    $field.after('<span class="error-message" style="color: red;">This field is required.</span>');
                }
            });
        }

        if (!isValid) {
            unlockPlaceOrder();
            return;
        }

        var formData = {
            fname: fname,
            lname: lname,
            street1: street1,
            street2: street2,
            country_code: country_code,
            state: state,
            postcode: postcode,
            phone: phone,
            suburb: suburb,
            email: email,
            username: username,
            password: password,
            company_name:company_name,
            shipping_charge:shipping_charge,
            customer_order_type: customer_order_type,
            how_did_you_hear: how_did_you_hear
        };

        if ($('#shipcheckbox').is(':checked')) {
            formData.ship_fname = ship_fname;
            formData.ship_lname = ship_lname;
            formData.ship_company = ship_company;
            formData.ship_street1 = ship_street1;
            formData.ship_street2 = ship_street2;
            formData.ship_suburb = ship_suburb;
            formData.ship_country_code = ship_country_code;
            formData.ship_state = ship_state;
            formData.ship_postcode = ship_postcode;
            formData.order_comments = order_comments;
            formData.isShippingAddress = isShippingAddress;
        }

        if(order_cart_total > 0){
            if ($('#stripeId').is(':checked')) {

                if (cardNumber._empty) {
                    isValid = false;
                    $('#card-number-element').after('<span class="error-message" style="color: red;">Card number is required.</span>');
                }
        
                if (cardExpiry._empty) {
                    isValid = false;
                    $('#card-expiry-element').after('<span class="error-message" style="color: red;">Expiry date is required.</span>');
                }
        
                if (cardCvc._empty) {
                    isValid = false;
                    $('#card-cvc-element').after('<span class="error-message" style="color: red;">CVC is required.</span>');
                }
        
                if (!isValid) {
                    unlockPlaceOrder();
                    return;
                }
                
                stripe.createToken(cardNumber).then(function (result) {
    if (result.error) {
        $('#stripe-error').text(result.error.message).css('color', 'red');
        unlockPlaceOrder();
    } else {
        // Send the token to the server    
        formData.stripeToken = result.token.id;
        formData.payment_method = 'stripe';
        if (typeof window.dypPushCheckoutSteps === 'function') {
            window.dypPushCheckoutSteps('Stripe', customer_order_type);
        }

        var cent_total_amount = total_amount * 100; // Convert to cents

        fetch('/create-customer', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(response => {
            if (response.error === true) {  
                if(response.data)
                {
                    $('#stripe-error').text(response.message || response.data).css('color', 'red');
                    console.log(response.data);
                }else{
                    $('#email').after(`<span class="error-message" style="color: red;">${response.message}</span>`);
                }
                if (response.cart_empty) {
                    stopLoaderKeepLocked();
                } else {
                    unlockPlaceOrder();
                }
            } else {
                fetch('/charge-customer', {
                    method: 'POST', 
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        customer_id: response.id,
                        amount: cent_total_amount, // amount in cents
                        stripeToken: formData.stripeToken // Fix: Correct token usage
                    })
                })
                .then(response => response.json())
                .then(charge => {
                    if (charge.error === false) {
                        let url = "{{ route('thankyou', ['order_id' => ':orderId']) }}";
                        url = url.replace(':orderId', charge.order_id);
                        window.location.href = url;
                    } else {
                        $('#stripe-error').text(charge.data || charge.message || 'Payment failed. Please try again.').css('color', 'red');
                        if (charge.cart_empty) {
                            stopLoaderKeepLocked();
                        } else {
                            unlockPlaceOrder();
                        }
                        console.log(charge.data);
                    }
                })
                .catch(function () {
                    $('#stripe-error').text('Payment failed. Please try again.').css('color', 'red');
                    unlockPlaceOrder();
                });
            }
        })
        .catch(function () {
            $('#stripe-error').text('Something went wrong. Please try again.').css('color', 'red');
            unlockPlaceOrder();
        });
    }
});

            }else{

                formData.payment_method = 'afterPay';
                if (typeof window.dypPushCheckoutSteps === 'function') {
                    window.dypPushCheckoutSteps('Afterpay', customer_order_type);
                }

                $.ajax({
                    type: "POST",
                    url: "{{route('afterPay.checkout')}}", // Replace with your Laravel route
                    data: {
                        _token: "{{ csrf_token() }}", // Include CSRF token
                        data: formData // Include your data here
                    },
                    success: function(data) {
                        if (data.error == false) {
                            window.location = data.data; 
                        } else {
                            $('#afterPayError').text(data.data).css('color','red');
                            if (data.cart_empty) {
                                stopLoaderKeepLocked();
                            } else {
                                unlockPlaceOrder();
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        alert("Error: " + error);
                        unlockPlaceOrder();
                    }
                });
            }
        }else{
            formData.payment_method = 'free';
            if (typeof window.dypPushCheckoutSteps === 'function') {
                window.dypPushCheckoutSteps('Free Order', customer_order_type);
            }

            $.ajax({
                type: "POST",
                url: "{{route('free_order.checkout')}}", // Replace with your Laravel route
                data: {
                    _token: "{{ csrf_token() }}", // Include CSRF token
                    data: formData // Include your data here
                },
                success: function(data) {
                    if (data.error == false) {
                        window.location = data.data; 
                    } else {
                        $('#afterPayError').text(data.data).css('color','red');
                        if (data.cart_empty) {
                            stopLoaderKeepLocked();
                        } else {
                            unlockPlaceOrder();
                        }
                    }
                },
                error: function(xhr, status, error) {
                    alert("Error: " + error);
                    unlockPlaceOrder();
                }
            });
        }
    });
</script>

<script>
    $(function () {
        $("#shipcheckbox").click(function () {
            if ($(this).is(":checked")) {
                $("#dvPassport").show();
                $("#AddPassport").hide();
            } else {
                $("#dvPassport").hide();
                $("#AddPassport").show();
            }
        });
    });

    $('#state').select2({
            placeholder: 'Select state',
            allowClear: false
        });

    $('#ship_state').select2({
        placeholder: 'Select state',
        allowClear: false
    });

    $('#checkout-delivery-toggle').on('click', function () {
        const $card = $('#checkout-delivery-card');
        const isCollapsed = $card.toggleClass('is-collapsed').hasClass('is-collapsed');
        $(this).attr('aria-expanded', isCollapsed ? 'false' : 'true');
    });

</script>
@php
    $dlCheckoutItems = [];
    foreach (($cart->items ?? []) as $cItem) {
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
        $dlCheckoutItems[] = [
            'item_id' => (string) $cItem->product_id,
            'item_name' => (string) $cTitle,
            'price' => round($cPrice, 2),
            'quantity' => $cQty,
        ];
    }
    $dlCheckoutValue = round((float) ($CartTotal['total'] ?? $CartTotal['subtotal'] ?? 0), 2);
@endphp
<script>
    window.dypCheckoutItems = @json($dlCheckoutItems);
    window.dypCheckoutValue = @json($dlCheckoutValue);
    window.dypShippingTracked = false;
    window.dypPaymentTracked = false;
    window.dypPushCheckoutSteps = function(paymentType, orderType) {
        if (typeof window.dypPushEcommerce !== 'function') return;
        if (!window.dypShippingTracked) {
            window.dypShippingTracked = true;
            window.dypPushEcommerce('add_shipping_info', {
                currency: 'AUD',
                value: window.dypCheckoutValue || 0,
                shipping_tier: String(orderType) === '1' ? 'In-Store Pickup' : 'Shipping',
                items: window.dypCheckoutItems || []
            });
        }
        if (!window.dypPaymentTracked) {
            window.dypPaymentTracked = true;
            window.dypPushEcommerce('add_payment_info', {
                currency: 'AUD',
                value: window.dypCheckoutValue || 0,
                payment_type: paymentType || 'Unknown',
                items: window.dypCheckoutItems || []
            });
        }
    };
    if (typeof window.dypPushEcommerce === 'function') {
        window.dypPushEcommerce('begin_checkout', {
            currency: 'AUD',
            value: @json($dlCheckoutValue),
            items: @json($dlCheckoutItems)
        });
    }
</script>
@endsection
