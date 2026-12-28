<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartData;
use App\Models\Country;
use App\Models\Coupon;
use App\Models\Affiliate;
use App\Models\Shipping;
use App\Models\State;
use App\Models\Product;
use App\Models\GiftCardCategory;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Services\CartService;
use Illuminate\Support\Facades\Session;
use App\Mail\MakeOrder;
use App\Models\TestPrint;
use App\Models\product_sale;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Facades\Image;
use Carbon\Carbon;

class CartController extends Controller
{
    protected $CartService;
    public function __construct(CartService $CartService)
    {
        $this->CartService = $CartService;
    }

    public function applyReferralCouponIfNeeded()
    {
      
        if (Auth::check() && !empty(Auth::user())) {
            $user = Auth::user();
            $auth_id = $user->id;
            $cart = Cart::where('user_id', $auth_id)->with('items.product')->first();
            // If no referral code in session, check if user is referred and has no orders
            if (!Session::has('referral_code') && $user->referred_by && $user->orders()->count() === 0 && $cart && $cart->items->count() > 0) {
                $affiliate = Affiliate::find($user->referred_by);
                if ($affiliate && $affiliate->coupon_code) {
                    $coupon = Coupon::where('code', $affiliate->coupon_code)->where('is_active', true)->first();
    
                    if ($coupon) {
                        $total = $this->CartService->getCartTotal();
                        $amount = ($coupon->amount / 100) * $total['subtotal'];
    
                        Session::put('referral_code', $affiliate->referral_code); // store for future logic
                        $canApplyReferral = false;
                        if (!Session::has('referral_discount_removed')) {
                            if (!Session::has('coupon')) {
                                $canApplyReferral = true;
                            } else {
                                $existingCouponCode = is_array(Session::get('coupon')) ? (Session::get('coupon.code') ?? '') : (string)Session::get('coupon');
                                $existingCoupon = Coupon::where('code', $existingCouponCode)->first();
                                if ($existingCoupon && $existingCoupon->auto_applied == '1') {
                                    $canApplyReferral = true; // Affiliate referral discount takes priority over generic auto-applied store coupons
                                }
                            }
                        }

                        if ($canApplyReferral) {
                            Session::put('coupon', [
                                'code' => $coupon->code,
                                'discount_amount' => $amount,
                            ]);
                        } elseif (Session::has('coupon') && is_array(Session::get('coupon')) && strcasecmp(Session::get('coupon.code'), $coupon->code) === 0) {
                            Session::put('coupon.discount_amount', $amount);
                        }
                    }
                }
            }
    
        } else {
            // Guest user logic with referral_code already in session
            $session_id = Session::getId();
            $cart = Cart::where('session_id', $session_id)->with('items.product')->first();
    
            if (Session::has('referral_code') && $cart && $cart->items->count() > 0) {
                $referralCode = Session::get('referral_code');
                $affiliate = Affiliate::where('referral_code', $referralCode)->first();
    
                if ($affiliate && $affiliate->coupon_code) {
                    $coupon = Coupon::where('code', $affiliate->coupon_code)->where('is_active', true)->first();
    
                    if ($coupon) {
                        $total = $this->CartService->getCartTotal();
                        $amount = ($coupon->amount / 100) * $total['subtotal'];
    
                        $canApplyReferral = false;
                        if (!Session::has('referral_discount_removed')) {
                            if (!Session::has('coupon')) {
                                $canApplyReferral = true;
                            } else {
                                $existingCouponCode = is_array(Session::get('coupon')) ? (Session::get('coupon.code') ?? '') : (string)Session::get('coupon');
                                $existingCoupon = Coupon::where('code', $existingCouponCode)->first();
                                if ($existingCoupon && $existingCoupon->auto_applied == '1') {
                                    $canApplyReferral = true; // Affiliate referral discount takes priority over generic auto-applied store coupons
                                }
                            }
                        }

                        if ($canApplyReferral) {
                            Session::put('coupon', [
                                'code' => $coupon->code,
                                'discount_amount' => $amount,
                            ]);
                        } elseif (Session::has('coupon') && is_array(Session::get('coupon')) && strcasecmp(Session::get('coupon.code'), $coupon->code) === 0) {
                            Session::put('coupon.discount_amount', $amount);
                        }
                    }
                }
            }
        }
    }
    

    public function addToCart(Request $request)
    {
        if (
            $request->item_type === 'hand_craft'
            && Session::get('shop_shipping_country', 'AU') === 'NZ'
        ) {
            return response()->json([
                'error' => true,
                'message' => 'Handcrafted products are not available for customers in New Zealand.',
            ]);
        }

        if (Session::has('coupon')) {
                $currentCoupon = Session::get('coupon');
                $couponCodeStr = is_array($currentCoupon) ? ($currentCoupon['code'] ?? '') : (string)$currentCoupon;
                Session::forget('coupon');
                $request_data = request()->merge(['coupon_code' => $couponCodeStr]);
                $response = $this->applyCoupon($request_data);
                if ($response['success'] === false) {
                    Session::forget('coupon');
                }
            }

        if ($request->item_type == 'hand_craft') {
            $slug = 'hand-craft';
            $hand_craft_cat = $this->CartService->getProductStock($slug, $request->cart_items[0]['product_id']);

            if ($hand_craft_cat) {
                $quantity = $request->cart_items[0]['quantity'];
                $stock_qty = $hand_craft_cat->getProductStock->qty;

                if ($stock_qty <  $quantity) {
                    return response()->json(['error' => true, 'message' => 'Maximum quantity limited to 1.']);
                }
            }
        }

        $auth_id = Auth::check() && !empty(Auth::user()) ? Auth::user()->id : null;
        $session_id = $auth_id ? null : Session::getId();
        $shippingCountry = Country::whereIn('code', ['AU', 'NZ'])
            ->where('code', Session::get('shop_shipping_country', 'AU'))
            ->first()
            ?? Country::where('code', 'AU')->firstOrFail();

        $cart = Cart::firstOrCreate([
            "user_id" => $auth_id,
            "coupon_id" => null,
            "session_id" => $session_id
        ], [
            "coupon_id" => null,
            "shipping_country_id" => $shippingCountry->id
        ]);

        if (
            (int) $cart->shipping_country_id !== (int) $shippingCountry->id
            && $cart->items()->exists()
        ) {
            $cartCountryName = $cart->shippingCountry->name ?? 'the previously selected country';

            return response()->json([
                'error' => true,
                'country_conflict' => true,
                'message' => "Your cart already contains products for {$cartCountryName}. "
                    . "To add products for {$shippingCountry->name}, you must remove the existing cart products. "
                    . "Clear the cart to continue, or keep your existing cart and select products for {$cartCountryName}.",
            ]);
        }

        $cart->update(['shipping_country_id' => $shippingCountry->id]);

        if ($cart) {

            $cartId = $cart->id;
            $itemType = $request->item_type ?? '';

            if ($itemType == 'hand_craft') {

                if ($hand_craft_cat) {

                    $cartData = CartData::firstWhere([
                        ['product_type', 'hand_craft'],
                        ['product_id', $request->cart_items[0]['product_id']],
                        ['cart_id', $cartId]
                    ]);

                    if ($cartData) {

                        if ($stock_qty <  $cartData->quantity + $request->cart_items[0]['quantity']) {
                            return response()->json(['error' => true, 'message' => 'Maximum quantity limited to 1']);
                        }
                    }
                }
            }

            $giftcard = $itemType == 'gift_card' ? [
                'from' => $request->from,
                'giftcard_msg' => $request->giftcard_msg,
                'reciept_email' => $request->reciept_email
            ] : [];

            $photoForSale = $itemType == 'photo_for_sale' ? [
                'photo_for_sale_size' => $request->photo_for_sale_size,
                'photo_for_sale_type' => $request->photo_for_sale_type,
                'product_min_max_price' => $request->product_min_max_price
            ] : [];


            foreach ($request->cart_items as $cart_item) {
                $product_id = $cart_item['product_id'];
                $quantity = $cart_item['quantity'];

                $is_package = isset($cart_item['is_package']) ? $cart_item['is_package'] : 0;
                $package_price = isset($cart_item['package_price']) ? $cart_item['package_price'] : null;
                $package_product_id = isset($cart_item['package_product_id']) ? $cart_item['package_product_id'] : null;
                
                $testPrint = '0';
                $packageItemCount = 0; // Track how many package items we've added for this package

                foreach ($request->selectedImages as $selectedImage) {

                    $ImagePath = $selectedImage;
                    $wtrelativeImagePath = '';

                    if (isset($cart_item['testPrint']) && !empty($cart_item['testPrint'])) {
                        $testPrint = $cart_item['testPrint'];
                        $testPrintPrice = $cart_item['testPrintPrice'];
                        $testPrintQty = $cart_item['testPrintQty'];
                        $testPrintCatId = $cart_item['testPrintCategory_id'];

                        $testPrintData = TestPrint::where('category_id',$testPrintCatId)->first();

                        if($cart_item['quantity'] < $testPrintData->min_qty || $cart_item['quantity'] > (int)$testPrintData->qty) {
                            return response()->json([
                                'error' => true,
                                'message' => 'The quantity must be greater than 1 and less than or equal to ' . $testPrintData->qty . '.'
                            ]);
                        }
                        $wtrelativeImagePath = $this->CartService->addWaterMark($ImagePath);
                    }
                    
                    // For package products, check if this package already exists in cart
                    $packageAlreadyInCart = false;
                    if ($is_package && $package_product_id) {
                        $packageAlreadyInCart = CartData::where('cart_id', $cartId)
                            ->where('package_product_id', $package_product_id)
                            ->exists();
                    }
                    
                    // For package products, only set package_price for the first item from this package
                    $finalPackagePrice = $package_price;
                    if ($is_package && $package_price) {
                        if (!$packageAlreadyInCart && $packageItemCount == 0) {
                            // First item of this package gets the package price
                            $finalPackagePrice = $package_price;
                            $packageItemCount++;
                        } else {
                            // Subsequent items get null package price
                            $finalPackagePrice = null;
                        }
                    }

                    $insertData = [
                        "cart_id" => $cartId,
                        "product_id" => $product_id,
                        "quantity" => $quantity,
                        "selected_images" => $ImagePath,
                        "product_type" => $itemType,
                        "product_price" => $request->card_price ?? 0,
                        "is_test_print" => isset($testPrint) && ($testPrint == '1') ? '1' : '0',
                        "test_print_price" => isset($testPrintPrice) && !empty($testPrintPrice) ? $testPrintPrice  : 0.00,
                        "test_print_qty" => isset($testPrintQty) && !empty($testPrintQty) ? $testPrintQty  : '',
                        "watermark_image" => isset($testPrintQty) && !empty($testPrintQty) ? $wtrelativeImagePath  : '',
                        "test_print_cat" => isset($testPrintQty) && !empty($testPrintQty) ? $testPrintCatId : '',
                        "is_package" => $is_package,
                        "package_price" => $finalPackagePrice,
                        "package_product_id" => $package_product_id
                    ];

                    if ($itemType == 'gift_card') {
                        $insertData = array_merge($insertData, [
                            'product_desc' => json_encode($giftcard),
                            'product_type' => $itemType,
                            'product_price' => $request->card_price
                        ]);
                    }

                    if ($itemType == 'photo_for_sale') {
                        $insertData = array_merge($insertData, [
                            'product_desc' => json_encode($photoForSale),
                            'product_type' => $itemType,
                            'product_price' => $request->card_price
                        ]);
                    }

                    if ($itemType == 'hand_craft') {
                        $insertData = array_merge($insertData, [
                            'product_type' => $itemType,
                            'product_price' => $request->card_price
                        ]);
                    }

                    $existingCartItem = CartData::where('cart_id', $cartId)
                        ->where('product_id', $product_id)
                        ->where('selected_images', $ImagePath)
                        ->first();

                    if ($existingCartItem) {
                        $existingCartItem->quantity += $quantity;
                        if ($itemType == 'gift_card') {
                            $existingCartItem->product_desc = json_encode($giftcard) ?? '';
                            $existingCartItem->product_type = $itemType ?? '';
                            $existingCartItem->product_price = $request->card_price ?? '';
                        }

                        if ($itemType == 'photo_for_sale') {
                            $existingCartItem->product_desc = json_encode($photoForSale) ?? '';
                            $existingCartItem->product_type = $itemType ?? '';
                            $existingCartItem->product_price = $request->card_price ?? '';
                        }

                        if ($itemType == 'hand_craft') {
                            $existingCartItem->product_type = $itemType ?? '';
                            $existingCartItem->product_price = $request->card_price ?? '';
                        }

                        $existingCartItem->save();
                    } else {
                        CartData::create($insertData);
                    }
                }
            }
        }

        if ($request->filled('coupon_code')) {
            $couponReq = new Request(['coupon_code' => trim($request->coupon_code)]);
            $this->applyCoupon($couponReq);
        }

        if ($auth_id && !empty($auth_id)) {
            $cart = Cart::where('user_id', $auth_id)->with('items.product')->first();
        } else {
            $cart = Cart::where('session_id', $session_id)->with('items.product')->first();
        }

        $cartCount = CartData::where('cart_id', $cartId)->sum('quantity');
        isset($cartCount) && !empty($cartCount) ? $cartCount : 0;


        $this->applyReferralCouponIfNeeded();

        if (!Session::has('coupon')) {
            foreach ($cart->items as $item) {
                if ($item->product_type === 'gift_card') {
                    continue;
                }
                $productCategoryId = $item->product ? (string)$item->product->category_id : null;
                $productId = (string)$item->product_id;
                $this->CartService->autoAppliedCoupon($productId, $productCategoryId, $cartCount);
                // Check if a coupon was applied and terminate the loop if it was
                if (Session::has('coupon')) {
                    break; // Exit the loop if a coupon is applied
                }
            }
        }

        // Recalculate shipping after adding items to cart
        $this->recalculateShippingAfterCartUpdate();

        // Build GTM ecommerce payload for add_to_cart event
        $ecommerceItems = [];
        $ecommerceValue = 0.0;
        $reqItemType = (string) ($request->item_type ?? 'shop');
        $reqImagesCount = is_array($request->selectedImages) && count($request->selectedImages) > 0
            ? count($request->selectedImages)
            : 1;
        foreach (($request->cart_items ?? []) as $ci) {
            $pid = (int) ($ci['product_id'] ?? 0);
            $qty = max(1, (int) ($ci['quantity'] ?? 1));
            if ($pid <= 0) {
                continue;
            }
            $detail = $this->CartService->getProductDetailsByType($pid, $reqItemType);
            $itemName = $detail->product_title ?? ('Product #' . $pid);
            $unitPrice = isset($ci['package_price']) && is_numeric($ci['package_price'])
                ? (float) $ci['package_price']
                : (isset($request->card_price) && is_numeric($request->card_price)
                    ? (float) $request->card_price
                    : (float) ($detail->product_sale_price ?? $detail->product_price ?? 0));
            $totalQty = $reqItemType === 'shop' ? ($qty * $reqImagesCount) : $qty;
            $ecommerceValue += $unitPrice * $totalQty;
            $ecommerceItems[] = [
                'item_id' => (string) $pid,
                'item_name' => (string) $itemName,
                'price' => round($unitPrice, 2),
                'quantity' => $totalQty,
            ];
        }

        return response()->json([
            'error' => false,
            'message' => 'Cart updated',
            'count' => $cartCount,
            'ecommerce' => [
                'currency' => 'AUD',
                'value' => round($ecommerceValue, 2),
                'items' => $ecommerceItems,
            ],
        ]);
    }

    public function orderType(Request $request){
       $order_type = $request['order_type'];
       Session::put('order_type',$order_type);
       return response()->json(['order_type' => $request->order_type]);
    }


    public function shutterPoint(Request $request){
        $shutter_point = $request['shutter_point'];
        Session::put('shutter_point', $shutter_point);

        if (Auth::check()) {
            Cart::where('user_id', Auth::id())
                ->whereNull('session_id')
                ->update(['shutter_point' => $shutter_point]);
        }

        return response()->json([
            'success' => true,
            'order_type' => Session::get('order_type')
        ]);
    }


    public function cart()
    {
        $affiliate_sales = null;

        if (Auth::check() && !empty(Auth::user())) {
            $auth_id = Auth::user()->id;
            $cart = Cart::where('user_id', $auth_id)->where('session_id' , null)->with(['items' => function($query) {
                // Order items so package items come first, then regular items
                // Within package items, order by package_product_id, then by creation time
                $query->orderByRaw('CASE WHEN is_package = 1 THEN 0 ELSE 1 END, package_product_id ASC, created_at ASC');
            }, 'items.product'])->first();
            
            if(Auth::user()->role === 'affiliate'){
                $affiliate_id = Auth::user()->affiliate->id;
                $affiliate_sales = \App\Models\AffiliateSale::getTotalsForAffiliate($affiliate_id);

                if(Session::has('shutter_point')){
                    $cart->update(['shutter_point'=>Session::get('shutter_point')]);
                }
            }

        } else {
            $session_id = Session::getId();
            $cart = Cart::where('session_id', $session_id)->with(['items' => function($query) {
                // Order items so package items come first, then regular items
                // Within package items, order by package_product_id, then by creation time
                $query->orderByRaw('CASE WHEN is_package = 1 THEN 0 ELSE 1 END, package_product_id ASC, created_at ASC');
            }, 'items.product'])->first();
        }

        $session_id = Session::getId();

        $countries = Country::with('states')->find(14);
        $cartCountry = $cart ? $cart->shippingCountry : null;
        $cartCountry = $cartCountry
            ?? Country::where('code', Session::get('shop_shipping_country', 'AU'))->first()
            ?? Country::where('code', 'AU')->first();
        
        $this->applyReferralCouponIfNeeded();

        if (!Session::has('coupon') && $cart && !$cart->items->isEmpty()) {
            $cartCount = CartData::where('cart_id', $cart->id)->sum('quantity');
            foreach ($cart->items as $item) {
                if ($item->product_type === 'gift_card') {
                    continue;
                }
                $productCategoryId = $item->product ? (string)$item->product->category_id : null;
                $productId = (string)$item->product_id;
                $this->CartService->autoAppliedCoupon($productId, $productCategoryId, $cartCount);
                if (Session::has('coupon')) {
                    break;
                }
            }
        }

        $CartTotal = $this->CartService->getCartTotal();

        $shipping = $this->CartService->getShippingCharge();
        
        $page_content = ["meta_title" => config('constant.pages_meta.cart.meta_title'), "meta_description" => config('constant.pages_meta.cart.meta_description')];

        if (!empty($cart)) {
            return response()
                ->view('front-end.cart', compact('cart', 'CartTotal', 'shipping', 'affiliate_sales', 'countries', 'cartCountry', 'page_content'))
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        } else {

            return redirect('shop');
        }
    }

    public function removeFromCart($product_id)
    {
        if (Auth::check() && !empty(Auth::user())) {
            $auth_id = Auth::user()->id;
            $cart = Cart::where('user_id', $auth_id)->with('items.product')->first();
        } else {
            $session_id = Session::getId();
            $cart = Cart::where('session_id', $session_id)->with('items.product')->first();
        }

        if ($cart) {
            $CartData = CartData::where('cart_id', $cart->id)
                ->where('id', $product_id)
                ->delete();
        }

        if (!$cart->items->isEmpty()) {
            if (Session::has('coupon')) {
                $request_data = request()->merge(['coupon_code' => Session::get('coupon')]);
                $response = $this->applyCoupon($request_data);
                if ($response['success'] === false) {
                    Session::forget('coupon');
                }
            }

            if (!Session::has('coupon')) {

                $auth_id = Auth::check() && !empty(Auth::user()) ? Auth::user()->id : null;
                $session_id = $auth_id ? null : Session::getId();

                if ($auth_id && !empty($auth_id)) {
                    $cart = Cart::where('user_id', $auth_id)->with('items.product')->first();
                } else {
                    $cart = Cart::where('session_id', $session_id)->with('items.product')->first();
                }

                $cartId = '';
                if (isset($cart) && !empty($cart)) {
                    $cartId = $cart->id;
                }

                $cartCount = CartData::where('cart_id', $cartId)->sum('quantity');
                isset($cartCount) && !empty($cartCount) ? $cartCount : 0;

                $this->applyReferralCouponIfNeeded();

                if (!Session::has('coupon')) {

                    foreach ($cart->items as $item) {
                        if ($item->product_type === 'gift_card') {
                            continue;
                        }
                        $productCategoryId = $item->product ? (string)$item->product->category_id : null;
                        $productId = (string)$item->product_id;
                        $this->CartService->autoAppliedCoupon($productId, $productCategoryId, $cartCount);
                        // Check if a coupon was applied and terminate the loop if it was
                        if (Session::has('coupon')) {
                            break; // Exit the loop if a coupon is applied
                        }
                    }
                }
            }


        }

        // Check if the cart is empty and forget the coupon if necessary
        if ($cart->items->isEmpty()) {
            Session::forget('coupon');
        }

        // Recalculate shipping after item removal
        $this->recalculateShippingAfterCartUpdate();

        return redirect()->route('cart')->with('success', 'Item removed from cart');
    }

    public function clearCart()
    {
        if (Auth::check() && !empty(Auth::user())) {
            $auth_id = Auth::user()->id;
            $cart = Cart::where('user_id', $auth_id)->with('items.product')->first();
        } else {
            $session_id = Session::getId();
            $cart = Cart::where('session_id', $session_id)->with('items.product')->first();
        }

        if ($cart) {
            CartData::where('cart_id', $cart->id)->delete();
            Session::forget('coupon');
            $this->recalculateShippingAfterCartUpdate();
        }

        session()->flash('success', 'Cart is cleared');
    }



    public function applyCoupon(Request $request)
    {
        $couponCode = is_array($request->coupon_code) ? ($request->coupon_code['code'] ?? '') : $request->coupon_code;
        $couponCode = trim((string)$couponCode);

        if (empty($couponCode)) {
            return ['success' => false, 'message' => 'Please enter a coupon code.'];
        }

        // Option A Non-Stackable Rule: Check if a discount / coupon is already applied
        if (Session::has('coupon')) {
            $currentCoupon = Session::get('coupon');
            $currentCode = is_array($currentCoupon) ? ($currentCoupon['code'] ?? '') : (string)$currentCoupon;

            if (strcasecmp($currentCode, $couponCode) === 0) {
                return ['success' => false, 'message' => 'This coupon code is already applied.'];
            }

            // Check if currently applied coupon is the affiliate referral discount
            $isAffiliateCoupon = false;
            if (Session::has('referral_code')) {
                $refCode = Session::get('referral_code');
                $affiliate = Affiliate::where('referral_code', $refCode)->first();
                if ($affiliate && strcasecmp($currentCode, $affiliate->coupon_code) === 0) {
                    $isAffiliateCoupon = true;
                }
            }

            if ($isAffiliateCoupon) {
                return [
                    'success' => false,
                    'message' => 'This promotional code cannot be combined with your existing affiliate discount. Please remove the existing discount first if you wish to use this code.'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'A coupon code (' . $currentCode . ') is already applied. Please remove it first to use a different code.'
                ];
            }
        }

        $coupon = Coupon::where('code', $couponCode)->where('is_active', true)->first();

        // Strict Separation: Gift Cards must not be applied in the Promo Code box
        if ($coupon && $coupon->is_gift_card == '1') {
            return ['success' => false, 'message' => 'This is an eGift Card code. Please enter it in the "Have an eGift Card / Gift Card?" section below.'];
        }

        $total = $this->CartService->getCartTotal();

        $cart = [];

        if (empty($coupon) && !isset($coupon)) {
            return ['success' => false, 'message' => 'Coupon is not valid.'];
        }

        if (!$coupon) {
            return ['success' => false, 'message' => 'Coupon does not exist'];
        }

        $currentDate = date('Y-m-d');

        if ($coupon->start_date > $currentDate) {
            return ['success' => false, 'message' => 'Coupon is not yet valid'];
        }

        if ($coupon->end_date < $currentDate) {
            return ['success' => false, 'message' => 'Coupon has expired'];
        }

        // if (!$coupon->isStarted()) {
        //     return ['success' => false, 'message' => 'Coupon is not yet valid'];
        // }

        // if ($coupon->isExpired()) {
        //     return ['success' => false, 'message' => 'Coupon has expired'];
        // }

        if (Auth::check() && !empty(Auth::user())) {
            $auth_id = Auth::user()->id;
            $cart = Cart::where('user_id', $auth_id)->with('items.product')->first();
        } else {
            $session_id = Session::getId();
            $cart = Cart::where('session_id', $session_id)->with('items.product')->first();
        }

        if (!$cart) {
            return ['success' => false, 'message' => 'Cart is empty'];
        }

        $hasPhysicalItems = $cart->items && $cart->items->contains(function ($item) {
            return $item->product_type !== 'gift_card';
        });

        $couponCategories = !empty($coupon->product_category) ? explode(',', $coupon->product_category) : [];
        $appliesToGiftCards = in_array('6', $couponCategories) || !empty($coupon->gift_card_ids);

        if (!$hasPhysicalItems && !$appliesToGiftCards) {
            return ['success' => false, 'message' => 'Coupons cannot be applied to orders containing only gift cards.'];
        }

        if (!$hasPhysicalItems && $appliesToGiftCards) {
            $giftCardSubtotal = 0;
            $hasMatchingGiftCard = false;
            foreach ($cart->items as $item) {
                if ($item->product_type === 'gift_card') {
                    $matches = true;
                    if (!empty($coupon->gift_card_ids) && $coupon->gift_card_ids !== 'all') {
                        $allowed = explode(',', $coupon->gift_card_ids);
                        if (!in_array((string)$item->product_id, $allowed)) {
                            $matches = false;
                        }
                    }
                    if ($matches) {
                        $hasMatchingGiftCard = true;
                        $giftCardSubtotal += ($item->product_price * $item->quantity);
                    }
                }
            }

            if (!$hasMatchingGiftCard || $giftCardSubtotal <= 0) {
                return ['success' => false, 'message' => 'This coupon is not valid for the gift card in your cart.'];
            }

            if ($coupon->minimum_spend > 0 && $giftCardSubtotal < $coupon->minimum_spend) {
                return ['success' => false, 'message' => 'You can use this coupon with a minimum spend of $' . number_format($coupon->minimum_spend, 2)];
            }

            if ($coupon->maximum_spend > 0 && $giftCardSubtotal > $coupon->maximum_spend) {
                return ['success' => false, 'message' => 'You can use this coupon with a maximum spend of $' . number_format($coupon->maximum_spend, 2)];
            }

            if ($coupon->type == '1') {
                $amount = ($coupon->amount / 100) * $giftCardSubtotal;
            } elseif ($coupon->type == '0') {
                $amount = min((float)$coupon->amount, $giftCardSubtotal);
            }

            Session::put('coupon', [
                'code' => $coupon->code,
                'discount_amount' => $amount,
            ]);

            return ['success' => true, 'message' => 'Coupon code applied successfully.'];
        }

        // Calculate eligible subtotal (excluding gift cards)
        $eligibleSubtotal = 0;
        foreach ($cart->items as $item) {
            if ($item->product_type !== 'gift_card') {
                if ($item->product_type == 'photo_for_sale' || $item->product_type == 'hand_craft') {
                    $product_price = $item->product_price;
                } else {
                    $currentDate = date('Y-m-d');
                    $sale_price = product_sale::where('sale_start_date', '<=', $currentDate)->where('sale_end_date', '>=', $currentDate)->where('product_id', $item->product_id)->first();
                    if (!empty($item->is_test_print) && $item->is_test_print == '1') {
                        $product_price = $item->test_print_price;
                    } else {
                        if (isset($sale_price) && !empty($sale_price)) {
                            $product_price = $sale_price->sale_price;
                        } else {
                            if (isset($item->is_package) && !empty($item->is_package) && ($item->is_package == 1)) {
                                $product_price = $item->package_price;
                            } else {
                                $product_price = $item->product->product_price ?? 0;
                            }
                        }
                    }
                }
                if (isset($item->is_package) && !empty($item->is_package) && ($item->is_package == 1)) {
                    $eligibleSubtotal += $product_price;
                } else {
                    $eligibleSubtotal += ($product_price * $item->quantity);
                }
            }
        }

        if($coupon->is_gift_card != '1'){

            if ($eligibleSubtotal < $coupon->minimum_cart_total) {
                return ['success' => false, 'message' => 'Cart total for eligible items is less than the minimum required to apply this coupon'];
            }

            if ($coupon->auto_applied != '1') {
                if ($eligibleSubtotal < $coupon->minimum_spend || ($coupon->maximum_spend > 0 && $eligibleSubtotal > $coupon->maximum_spend)) {
                    return ['success' => false, 'message' => 'you can use this coupon between ' . $coupon->minimum_spend . ' To ' . $coupon->maximum_spend . ' amount'];
                }
            }
            // if ($coupon->use_limit && $coupon->used >= $coupon->use_limit) {
            //     return ['success' => false, 'message' => 'This coupon has reached its usage limit.'];
            // }
        }

        if (isset($coupon->product_category) && !empty($coupon->product_category) && $coupon->product_category != null) {

            $couponCategories = explode(',', $coupon->product_category);

            $couponCategories = array_map('strval', $couponCategories);

            foreach ($cart->items as $item) {

                // Handle gift card items - they have category_id = 8
                if ($item->product_type == 'gift_card') {
                    $productCategory = '6'; // Gift card category ID
                } elseif ($item->product && $item->product->category_id) {
                    $productCategory = (string)$item->product->category_id;
                } else {
                    // Skip items without valid category
                    continue;
                }

                if (!in_array((string)$productCategory, $couponCategories)) {
                    return ['success' => false, 'message' => 'This coupon is not applicable to the items in your cart'];
                }

                if (in_array((string)$productCategory, $couponCategories)) {
                    if (isset($coupon->qty) && !empty($coupon->qty) && $coupon->qty > 0) {
                        if ((int)$item->quantity < (int)$coupon->qty) {
                            return ['success' => false, 'message' => 'Quantity in the cart is less than the coupon required ' . $coupon->qty . ' quantity.'];
                        }
                    }
                }
            }
        }

        if (isset($coupon->products) && !empty($coupon->products) && $coupon->products != null) {
            $couponProducts = explode(',', $coupon->products);
            foreach ($cart->items as $item) {

                // Skip gift card items in product-specific validation as they use GiftCardCategory, not Product
                // Gift card coupons should use product_category instead
                if ($item->product_type == 'gift_card') {
                    continue;
                }

                if (!$item->product) {
                    continue;
                }

                if (!in_array($item->product->id, $couponProducts)) {
                    return ['success' => false, 'message' => 'This coupon is not applicable to the items in your cart based on product'];
                }

                if (in_array($item->product->id, $couponProducts)) {
                    if (isset($coupon->qty) && !empty($coupon->qty) && $coupon->qty > 0) {
                        if ((int)$item->quantity < (int)$coupon->qty) {
                            return ['success' => false, 'message' => 'Quantity in the cart is less than the coupon required ' . $coupon->qty . ' quantity.'];
                        }
                    }
                }
            }
        }

        if (!isset($coupon->products) && empty($coupon->products) && !isset($coupon->product_category) && empty($coupon->product_category)) {

            foreach ($cart->items as $item) {
                if (isset($coupon->qty) && !empty($coupon->qty) && $coupon->qty > 0) {
                    if ((int)$item->quantity < (int)$coupon->qty) {
                        return ['success' => false, 'message' => 'Quantity in the cart is less than the coupon required ' . $coupon->qty . ' quantity.'];
                    }
                }
            }
        }


        if ($coupon->use_limit !== null && $coupon->use_limit <= 0) {
            return ['success' => false, 'message' => 'Your coupon limit has expired.'];
        }

        $amount = 0;

        // Slug rule: only when checkbox enabled AND slug + type + value filled – then apply “leave first, rest discount” for that category. Otherwise existing behaviour unchanged.
        $slugRuleActive = ($coupon->rule_enabled ?? false)
            && !empty($coupon->rule_apply_slug)
            && in_array($coupon->rule_rest_discount_type ?? null, ['percent', 'amount'], true)
            && isset($coupon->rule_rest_discount_value) && $coupon->rule_rest_discount_value !== '' && $coupon->rule_rest_discount_value !== null
            && $coupon->is_gift_card != '1';
        if ($slugRuleActive) {
            $categoryBySlug = ProductCategory::where('slug', $coupon->rule_apply_slug)->orWhere('id', $coupon->rule_apply_slug)->first();
            if ($categoryBySlug) {
                $slugItems = $cart->items->filter(function ($item) use ($categoryBySlug) {
                    return $item->product_type !== 'gift_card' && $item->product_type !== 'photo_for_sale' && $item->product_type !== 'hand_craft'
                        && $item->product && (string)$item->product->category_id === (string)$categoryBySlug->id;
                })->sortBy('id')->values();
                $slugExtraDiscount = 0;
                $leaveFirst = ($coupon->rule_leave_first ?? true);

                // If leave-first is enabled, we must have at least 2 eligible items in the cart,
                // otherwise this coupon rule can't be applied as intended.

                // dd($slugItems);
                if ($leaveFirst && ($slugItems->count() > 0 ? ($slugItems[0]->quantity ?? 0 < 2) : false)) {
                    return ['success' => false, 'message' => 'Add at least 2 quantity of products in this category to apply this coupon rule.'];
                }                
                dd('safe');
                Log::channel('single')->info('Coupon slug rule', [
                    'subtotal' => $total['subtotal'],
                    'rule_apply_slug' => $coupon->rule_apply_slug,
                    'rule_rest_discount_type' => $coupon->rule_rest_discount_type,
                    'rule_rest_discount_value' => $coupon->rule_rest_discount_value,
                    'leave_first' => $leaveFirst,
                    'slug_items_count' => $slugItems->count(),
                ]);

                foreach ($slugItems as $index => $item) {
                    $itemTotal = $this->getCartItemTotalForCoupon($item, $index);
                    // if ($leaveFirst && $index === 0) {
                    //     Log::channel('single')->info('Slug rule: skip first item (full price)', [
                    //         'index' => $index, 'product_id' => $item->product_id ?? null,
                    //         'item_total' => $itemTotal, 'quantity' => $item->quantity,
                    //     ]);
                    //     continue;
                    // }
                    if ($coupon->rule_rest_discount_type === 'percent') {
                        $itemDiscount = ($itemTotal * (float)$coupon->rule_rest_discount_value) / 100;
                    } else {
                        $itemDiscount = min((float)$coupon->rule_rest_discount_value * $item->quantity, $itemTotal);
                    }
                    $slugExtraDiscount += $itemDiscount;
                    Log::channel('single')->info('Slug rule: discount applied', [
                        'index' => $index, 'product_id' => $item->product_id ?? null,
                        'item_total' => $itemTotal, 'quantity' => $item->quantity,
                        'item_discount' => round($itemDiscount, 2),
                    ]);
                }

                Log::channel('single')->info('Coupon slug rule total', [
                    'slug_extra_discount' => round($slugExtraDiscount, 2),
                    'after_discount_subtotal' => round($total['subtotal'] - $slugExtraDiscount, 2),
                ]);

                $amount = $slugExtraDiscount;
            }
        }

        // Existing behaviour: when slug rule is off, or slug rule could not be applied (no category / no matching items), use main coupon (gift card / type 0 / type 1).
        if (!$slugRuleActive || $amount == 0) {
            if($coupon->is_gift_card == '1'){
                if($coupon->amount <= 0){
                    return ['success' => false, 'message' => 'Expired Gift card voucher.'];
                }
                $amount = $coupon->amount;
            } else {
                if ($coupon->type == "0") {
                    $amount = $coupon->amount;
                } elseif ($coupon->type == "1") {
                    $amount = ($coupon->amount / 100) * $eligibleSubtotal;
                }
            }
        }

        $amount = min($amount, $eligibleSubtotal);
        // $coupon->used++;
        $coupon->save();

        Session::put('coupon', [
            'code' => $coupon->code,
            'discount_amount' => $amount,
        ]);

        return ['success' => true, 'total' => $total['subtotal'] - $amount];
    }

    /**
     * Line total for a cart item (used by slug-rule discount only).
     */
    protected function getCartItemTotalForCoupon($item, $index)
    {
        if ($item->product_type === 'gift_card' || $item->product_type === 'photo_for_sale' || $item->product_type === 'hand_craft') {
            $product_price = $item->product_price;
        } else {
            $currentDate = date('Y-m-d');
            $sale_price = product_sale::where('sale_start_date', '<=', $currentDate)->where('sale_end_date', '>=', $currentDate)->where('product_id', $item->product_id)->first();
            if (!empty($item->is_test_print) && $item->is_test_print == '1') {
                $product_price = $item->test_print_price;
            } else {
                if (isset($sale_price) && !empty($sale_price)) {
                    $product_price = $sale_price->sale_price;
                } else {
                    if (isset($item->is_package) && !empty($item->is_package) && ($item->is_package == 1)) {
                        $product_price = $item->package_price;
                    } else {
                        $product_price = $item->product->product_price;
                    }
                }
            }
        }
        if (isset($item->is_package) && !empty($item->is_package) && ($item->is_package == 1)) {
            return $product_price;
        }
        if ($index === 0) {
            return $product_price * ($item->quantity-1);
        }
        return $product_price * $item->quantity;
    }

    public function resetCoupon()
    {
        Session::forget('coupon');
        if (Session::has('referral_code')) {
            Session::put('referral_discount_removed', true);
        }
        return back()->with('success', 'Coupon code has been reset successfully.');
    }

    public function checkGiftCardCoupon(Request $request)
    {
        $code = trim($request->coupon_code ?? '');
        $giftCardId = $request->gift_card_id;
        $price = (float)($request->card_price ?? 0);
        $qty = (int)($request->quantity ?? 1);

        if (empty($code)) {
            return response()->json(['success' => false, 'message' => 'Please enter a coupon code.']);
        }

        $coupon = Coupon::where('code', $code)->where('is_active', true)->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Coupon code does not exist.']);
        }

        if ($coupon->is_gift_card == '1') {
            return response()->json(['success' => false, 'message' => 'This is an eGift Card voucher code. Gift card vouchers cannot be used to purchase gift cards.']);
        }

        $currentDate = date('Y-m-d');
        if ($coupon->start_date && $coupon->start_date > $currentDate) {
            return response()->json(['success' => false, 'message' => 'Coupon is not yet active.']);
        }
        if ($coupon->end_date && $coupon->end_date < $currentDate) {
            return response()->json(['success' => false, 'message' => 'Coupon has expired.']);
        }

        $couponCategories = !empty($coupon->product_category) ? explode(',', $coupon->product_category) : [];
        $appliesToGiftCards = in_array('6', $couponCategories) || !empty($coupon->gift_card_ids);

        if (!$appliesToGiftCards) {
            return response()->json(['success' => false, 'message' => 'This coupon cannot be applied to gift cards.']);
        }

        if (!empty($coupon->gift_card_ids) && $coupon->gift_card_ids !== 'all') {
            $allowed = explode(',', $coupon->gift_card_ids);
            if (!in_array((string)$giftCardId, $allowed)) {
                return response()->json(['success' => false, 'message' => 'This coupon is not valid for this specific gift card.']);
            }
        }

        $totalItemPrice = $price * $qty;
        if ($coupon->minimum_spend > 0 && $totalItemPrice < $coupon->minimum_spend) {
            return response()->json(['success' => false, 'message' => 'Minimum spend of $' . number_format($coupon->minimum_spend, 2) . ' required.']);
        }

        $discountText = $coupon->type == '1' ? ($coupon->amount . '% off') : ('$' . number_format($coupon->amount, 2) . ' off');

        return response()->json([
            'success' => true,
            'code' => $coupon->code,
            'discount_type' => $coupon->type,
            'amount' => $coupon->amount,
            'discount_text' => $discountText,
            'message' => 'Coupon code "' . $coupon->code . '" is valid (' . $discountText . ') and will be applied to your order!'
        ]);
    }

    public function applyGiftCard(Request $request)
    {
        $code = trim($request->gift_card_code ?? $request->coupon_code ?? '');
        if (is_array($code)) {
            $code = $code['code'] ?? '';
        }

        if (empty($code)) {
            return ['success' => false, 'message' => 'Please enter a gift card code.'];
        }

        $giftCard = Coupon::where('code', $code)
            ->where('is_gift_card', '1')
            ->where('is_active', true)
            ->first();

        if (!$giftCard) {
            $regularCoupon = Coupon::where('code', $code)->where('is_active', true)->first();
            if ($regularCoupon && $regularCoupon->is_gift_card != '1') {
                return ['success' => false, 'message' => 'This is a discount coupon. Please enter it in the Coupon Code field.'];
            }
            return ['success' => false, 'message' => 'Gift card code is not valid or does not exist.'];
        }

        $currentDate = date('Y-m-d');
        if ($giftCard->start_date > $currentDate) {
            return ['success' => false, 'message' => 'Gift card is not yet valid.'];
        }

        if ($giftCard->end_date < $currentDate) {
            return ['success' => false, 'message' => 'Gift card has expired.'];
        }

        if ((float)$giftCard->amount <= 0) {
            return ['success' => false, 'message' => 'This gift card balance is $0.00.'];
        }

        $auth_id = Auth::check() && !empty(Auth::user()) ? Auth::user()->id : null;
        $session_id = $auth_id ? null : Session::getId();
        $cart = $auth_id ? Cart::where('user_id', $auth_id)->with('items')->first() : Cart::where('session_id', $session_id)->with('items')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return ['success' => false, 'message' => 'Your cart is empty.'];
        }

        $hasPhysicalItems = $cart->items->contains(function ($item) {
            return $item->product_type !== 'gift_card';
        });

        if (!$hasPhysicalItems) {
            return ['success' => false, 'message' => 'Gift cards cannot be used to purchase gift cards.'];
        }

        Session::put('gift_card', [
            'code' => $giftCard->code,
            'id' => $giftCard->id,
            'amount' => (float)$giftCard->amount,
        ]);

        $total = $this->CartService->getCartTotal();

        return [
            'success' => true,
            'message' => 'Gift card applied successfully! (Balance: $' . number_format($giftCard->amount, 2) . ')',
            'gift_card_discount' => $total['gift_card_discount'],
            'total' => $total['total'],
        ];
    }

    public function resetGiftCard()
    {
        Session::forget('gift_card');
        return back()->with('success', 'Gift card has been removed successfully.');
    }

    public function billingDetails(Request $request)
    {

        $state_name = State::whereId($request->state)->select('name')->first();
        $session_data = ['country' => $request->country, 'state' => $state_name, 'state_id' => $request->state, 'city' => $request->city, 'postcode' => $request->postcode];
        Session::put('billing_details', $session_data);
        return  redirect('cart');
    }

    public function updateCart(Request $request)
    {
        foreach ($request->data as $data) {
            if ($data['product_type'] == 'hand_craft') {
                $slug = 'hand-craft';
                $hand_craft_cat = $this->CartService->getProductStock($slug, $data['product_id']);

                if ($hand_craft_cat) {
                    $quantity = $data['quantity'];
                    $stock_qty = $hand_craft_cat->getProductStock->qty;
                    if ($stock_qty <  $quantity) {
                        return response()->json(['error' => true, 'message' => 'Product out of stock.']);
                    }
                }
            }

            if (isset($data['is_test_print']) && $data['is_test_print'] == '1') {

                $is_test_print_cat = $data['is_test_print'];

                $testPrintData = TestPrint::where('category_id', $is_test_print_cat)->first();

                if ((int)$data['quantity'] < $testPrintData->min_qty || (int)$data['quantity'] > (int)$testPrintData->qty) {
                    return response()->json([
                        'error' => true,
                        'message' => 'The quantity must be greater than 1 and less than or equal to ' . $testPrintData->qty . '.'
                    ]);
                }
            }

            CartData::whereId($data['rowId'])->update(['quantity' => $data['quantity']]);
        }

        $this->applyReferralCouponIfNeeded();

        if (Session::has('coupon')) {
            $currentCoupon = Session::get('coupon');
            $couponCodeStr = is_array($currentCoupon) ? ($currentCoupon['code'] ?? '') : (string)$currentCoupon;
            Session::forget('coupon');
            $request_data = request()->merge(['coupon_code' => $couponCodeStr]);
            $response = $this->applyCoupon($request_data);
            if ($response['success'] === false) {
                Session::forget('coupon');
            }
        }

        $auth_id = Auth::check() && !empty(Auth::user()) ? Auth::user()->id : null;
        $session_id = $auth_id ? null : Session::getId();

        

        if ($auth_id && !empty($auth_id)) {
            $cart = Cart::where('user_id', $auth_id)->with('items.product')->first();
        } else {
            $cart = Cart::where('session_id', $session_id)->with('items.product')->first();
        }

        $cartId = '';
        if (isset($cart) && !empty($cart)) {
            $cartId = $cart->id;
        }

        $cartCount = CartData::where('cart_id', $cartId)->sum('quantity');
        isset($cartCount) && !empty($cartCount) ? $cartCount : 0;

        if (!Session::has('coupon')) {
            foreach ($cart->items as $item) {
                if ($item->product_type === 'gift_card') {
                    continue;
                }
                $productCategoryId = $item->product ? (string)$item->product->category_id : null;
                $productId = (string)$item->product_id;
                $this->CartService->autoAppliedCoupon($productId, $productCategoryId, $cartCount);
                // Check if a coupon was applied and terminate the loop if it was
                if (Session::has('coupon')) {
                    break; // Exit the loop if a coupon is applied
                }
            }
        }

        // Recalculate shipping after cart update
        $this->recalculateShippingAfterCartUpdate();
        
        session()->flash('success', 'Cart updated successfully.');

        return response()->json(['error' => false, 'message' => 'Cart updated successfully.']);
    }

    public function getCartCount(Request $request)
    {
        $session_id = Session::getId();

        if (Auth::check() && !empty(Auth::user())) {
            $auth_id = Auth::user()->id;
            $cart = Cart::where('user_id', $auth_id)->with('items')->first();
        } else {
            $session_id = Session::getId();
            $cart = Cart::where('session_id', $session_id)->with('items')->first();
        }

        // Fetch the cart with items

        // Calculate the total count of items in the cart
        $itemCount = 0;
        if ($cart) {
            $itemCount = $cart->items->sum('quantity');
        }

        return $itemCount;
    }

    /**
     * Recalculate shipping after cart updates
     */
    private function recalculateShippingAfterCartUpdate()
    {
        try {
            $auth_id = Auth::check() && !empty(Auth::user()) ? Auth::user()->id : null;
            $session_id = $auth_id ? null : Session::getId();

            if ($auth_id && !empty($auth_id)) {
                $cart = Cart::where('user_id', $auth_id)->with('items.product')->first();
            } else {
                $cart = Cart::where('session_id', $session_id)->with('items.product')->first();
            }

            if ($cart && !$cart->items->isEmpty()) {
                // Prepare cart items for shipping calculation
                $cartItems = [];
                foreach ($cart->items as $item) {
                    $cartItems[] = [
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'product_type' => $item->product_type,
                        'is_test_print' => $item->is_test_print // Ensure this is passed
                    ];
                }

                // Calculate shipping and update session
                $shippingService = new \App\Services\CartShippingService();
                $shippingOptions = $shippingService->calculateShipping($cartItems);

                if (!empty($shippingOptions)) {
                    // Auto-select the best shipping option
                    $selectedShipping = $this->autoSelectShippingOption($shippingOptions);
                    
                    if ($selectedShipping) {
                        // Save to session
                        session([
                            'selected_shipping' => [
                                'carrier' => $selectedShipping['carrier'],
                                'service' => $selectedShipping['service'],
                                'price' => (float) $selectedShipping['price']
                            ]
                        ]);
                    }
                } else {
                    // Clear session shipping if no options are available
                    session()->forget('selected_shipping');
                    Log::info('No shipping options available, cleared session shipping in cart update');
                }
            } else {
                // Clear shipping if cart is empty
                session()->forget('selected_shipping');
            }
        } catch (\Exception $e) {
            // Log error but don't break the cart update
            Log::error('Error recalculating shipping after cart update: ' . $e->getMessage());
        }
    }

    /**
     * Auto-select the best shipping option
     */
    private function autoSelectShippingOption($shippingOptions)
    {
        // Check if there's already a session shipping selection
        $existingShipping = session('selected_shipping');
        
        if ($existingShipping) {
            // Try to find the existing selection in current options
            foreach ($shippingOptions as $option) {
                if ($option['carrier'] === $existingShipping['carrier'] && 
                    $option['service'] === $existingShipping['service']) {
                    return $option;
                }
            }
        }
        
        // Auto-selection logic: prioritize Australia Post snail_mail
        foreach ($shippingOptions as $option) {
            if ($option['carrier'] === 'auspost' && $option['service'] === 'snail_mail') {
                return $option;
            }
        }
        
        // Fallback to first option
        return $shippingOptions[0] ?? null;
    }

    /**
     * Get updated cart total from session
     */
    public function getUpdatedTotal()
    {
        try {
            // Get the current cart total with shipping from session
            $cartTotal = $this->CartService->getCartTotal();
            
            Log::info('Updated cart total requested:', [
                'total' => $cartTotal['total'],
                'subtotal' => $cartTotal['subtotal'],
                'shipping_charge' => $cartTotal['shippingCharge'],
                'session_shipping' => session('selected_shipping')
            ]);
            
            return response()->json([
                'success' => true,
                'total' => $cartTotal['total'],
                'subtotal' => $cartTotal['subtotal'],
                'shipping_charge' => $cartTotal['shippingCharge']
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting updated cart total: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error getting updated cart total'
            ]);
        }
    }
}
