<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Shipping;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\GiftCardCategory;
use App\Models\product_sale;
use App\Models\PhotoForSaleProduct;
use App\Models\HandCraftProduct;
use App\Models\UserDetails;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class CartService
{
    public function getCartTotal()
    {
        $affiliate_sales = null;

        if (Auth::check() && !empty(Auth::user())) {
            $auth_id = Auth::user()->id;
            $cart = Cart::where('user_id', $auth_id)->with('items.product')->first();

            if(Auth::user()->role === 'affiliate'){
                $affiliate_id = Auth::user()->affiliate->id;
                $affiliate_sales = \App\Models\AffiliateSale::getTotalsForAffiliate($affiliate_id);
            }

        } else {
            $session_id = Session::getId();
            $cart = Cart::where('session_id', $session_id)->with('items.product')->first();
        }

        $data = [];

        if (!$cart) {
            return 0;
        }


        $eligibleSubtotal = 0;
        $giftCardSubtotal = 0;

        foreach ($cart->items as $item) {

            if ($item->product_type == 'gift_card' || $item->product_type == 'photo_for_sale' || $item->product_type == 'hand_craft') {
                $product_price = $item->product_price;
            } else {

                $currentDate = Carbon::now();
                $currentDate = date('Y-m-d', strtotime($currentDate->toDateTimeString()));

                $sale_price = product_sale::where('sale_start_date', '<=', $currentDate)->where('sale_end_date', '>=', $currentDate)->where('product_id', $item->product_id)->first();

                if (!empty($item->is_test_print) && $item->is_test_print == '1') {
                    $product_price =  $item->test_print_price;
                } else {
                    if (isset($sale_price) && !empty($sale_price)) {
                        $product_price = $sale_price->sale_price;
                    } else {
                        if(isset($item->is_package) && !empty($item->is_package) && ($item->is_package == 1)){
                            $product_price = $item->package_price;
                        }else{
                            $product_price = $item->product->product_price;
                        }
                    }
                }
            }
            
            // For package items, don't multiply by quantity since package has fixed price
            if(isset($item->is_package) && !empty($item->is_package) && ($item->is_package == 1)){
                $lineTotal = $product_price;
            } else {
                $lineTotal = $product_price * $item->quantity;
            }

            if ($item->product_type === 'gift_card') {
                $giftCardSubtotal += $lineTotal;
            } else {
                $eligibleSubtotal += $lineTotal;
            }
        }

        $subtotal = $eligibleSubtotal + $giftCardSubtotal;
        
        $shippingCharge = 0;
        // Calculate the total after applying the discount
        $shippingCharge = $this->getShippingCharges($cart);

        $couponCode = Session::get('coupon'); // Assume coupon code is stored in session
        $discount = 0;
        $coupon_code = "";
        $coupon_id = "";
        $eligibleAfterDiscount = $eligibleSubtotal;

        if ($couponCode && $eligibleSubtotal > 0) {
            $coupon = Coupon::where(['code' => $couponCode['code']])->where('is_active', true)->first();

            $coupon_code = $couponCode;
            if ($coupon) {
                if ($coupon->is_gift_card == '1') {
                    Session::forget('coupon');
                    $coupon_code = "";
                } else {
                    // Use stored discount_amount when set by applyCoupon (includes slug rule when enabled); else recalculate – applied ONLY on eligible items
                    $stored = $couponCode['discount_amount'] ?? null;
                    if ($stored !== null && $stored !== '' && is_numeric($stored)) {
                        $discount = (float) $stored;
                    } else {
                        if ($coupon->type == '1') {
                            $discount = ($eligibleSubtotal * $coupon->amount) / 100;
                        } elseif ($coupon->type == '0') {
                            $discount = $coupon->amount;
                        }
                    }
                    $discount = min($discount, $eligibleSubtotal);
                    $coupon_id = $coupon->id;
                    $eligibleAfterDiscount = max(0, $eligibleSubtotal - $discount);
                }
            }
        } elseif ($couponCode && $eligibleSubtotal <= 0 && $giftCardSubtotal > 0) {
            $coupon = Coupon::where(['code' => $couponCode['code']])->where('is_active', true)->first();
            $couponCategories = ($coupon && !empty($coupon->product_category)) ? explode(',', $coupon->product_category) : [];
            $appliesToGiftCards = $coupon && (in_array('6', $couponCategories) || !empty($coupon->gift_card_ids));

            if ($coupon && $coupon->is_gift_card != '1' && $appliesToGiftCards) {
                $coupon_code = $couponCode;
                $stored = $couponCode['discount_amount'] ?? null;
                if ($stored !== null && $stored !== '' && is_numeric($stored)) {
                    $discount = (float) $stored;
                } else {
                    if ($coupon->type == '1') {
                        $discount = ($giftCardSubtotal * $coupon->amount) / 100;
                    } elseif ($coupon->type == '0') {
                        $discount = $coupon->amount;
                    }
                }
                $discount = min($discount, $giftCardSubtotal);
                $coupon_id = $coupon->id;
            } else {
                Session::forget('coupon');
                $coupon_code = "";
            }
        } elseif ($couponCode && $eligibleSubtotal <= 0) {
            // Cart has only gift cards: promo coupons cannot be applied
            Session::forget('coupon');
        }

        $giftCardDiscount = ($eligibleSubtotal <= 0) ? $discount : 0;
        $giftCardPayable = max(0, $giftCardSubtotal - $giftCardDiscount);

        if($cart->shutter_point == '1' && !empty($affiliate_sales)){
            $eligibleAfterDiscount = max(0, $eligibleAfterDiscount - $affiliate_sales->total_commission); // Ensure total is never negative
        }

        $order_type = 0;
        if(Session::has('order_type')){
            $order_type = Session::get('order_type');
            if($order_type != 0){
                $shippingCharge = 0;
            }
        }

        // Amount eligible for Gift Card redemption is non-gift-card items after discount + shipping
        $eligiblePayableForGiftCard = max(0, $eligibleAfterDiscount + $shippingCharge);
        $totalAfterShipping = $giftCardPayable + $eligiblePayableForGiftCard;

        // Gift Card handling from Session::get('gift_card')
        $giftCardSession = Session::get('gift_card');
        $gift_card_code = null;
        $gift_card_id = null;
        $gift_card_discount = 0;
        $gift_card_balance = 0;

        if ($giftCardSession && isset($giftCardSession['code']) && $eligibleSubtotal > 0) {
            $currentDate = date('Y-m-d');
            $giftCard = Coupon::where('code', $giftCardSession['code'])
                ->where('is_gift_card', '1')
                ->where('is_active', true)
                ->first();

            if ($giftCard && $giftCard->start_date <= $currentDate && $giftCard->end_date >= $currentDate && (float)$giftCard->amount > 0) {
                $gift_card_code = $giftCard->code;
                $gift_card_id = $giftCard->id;
                $gift_card_balance = (float)$giftCard->amount;
                // Gift card balance can only cover non-gift-card items (+ shipping). Gift card items must be paid separately!
                $gift_card_discount = min($gift_card_balance, (float)$eligiblePayableForGiftCard);
            } else {
                Session::forget('gift_card');
            }
        } elseif ($giftCardSession && $eligibleSubtotal <= 0) {
            // Cart only has gift cards: cannot redeem gift card to purchase gift card
            Session::forget('gift_card');
        }

        $finalPayableTotal = max(0, (float)$giftCardPayable + ((float)$eligiblePayableForGiftCard - (float)$gift_card_discount));

        $data = [
            'subtotal' => $subtotal,
            'eligible_subtotal' => $eligibleSubtotal,
            'gift_card_subtotal' => $giftCardSubtotal,
            'total' => $finalPayableTotal,
            'total_before_gift_card' => $totalAfterShipping,
            'coupon_discount' => $discount,
            'coupon_code' => $coupon_code,
            'coupon_id' => $coupon_id,
            'shippingCharge' => $shippingCharge,
            'gift_card_code' => $gift_card_code,
            'gift_card_id' => $gift_card_id,
            'gift_card_discount' => $gift_card_discount,
            'gift_card_balance' => $gift_card_balance,
        ];
        \Log::info('$data',$data);
        return $data;
    }

    public function getShippingCharges($cart){
        $hasPhysicalItems = $cart && $cart->items && $cart->items->contains(function ($item) {
            return $item->product_type !== 'gift_card';
        });

        if (!$hasPhysicalItems) {
            return 0;
        }

        // Check if user has selected shipping from session
        $selectedShipping = session('selected_shipping');

        
        if ($selectedShipping) {
            $selectedPrice = (float) ($selectedShipping['price'] ?? 0);

            $hasPhysicalItems = $cart && $cart->items && $cart->items->contains(function ($item) {
                return $item->product_type !== 'gift_card';
            });

            // Ignore stale/empty $0 session selections for physical items so checkout never uses a loading-race zero
            if ($selectedPrice > 0 || !$hasPhysicalItems) {
                return $selectedPrice;
            }

            session()->forget('selected_shipping');
        }
        
        // Check for test print items first
        // $hasTestPrint = false;
        // $hasRegularPrint = false;

        // foreach ($cart->items as $items) {
        //     if ($items->is_test_print == '1') {
        //         $hasTestPrint = true;
        //     }

        //     if ($items->is_test_print == '0') {
        //         $hasRegularPrint = true;
        //     }

        //     if ($hasTestPrint && $hasRegularPrint) {
        //         break;
        //     }
        // }

        // // If there are test print items, use the old test print shipping logic
        // if ($hasTestPrint) {
        //     $shipping_with_test_print = 0;
        //     $testPrintShipping = $this->getTestPrintShippingCharge()->amount;

        //     if ($hasTestPrint && $hasRegularPrint) {
        //         $shipping_with_test_print += $testPrintShipping + $this->getShippingCharge()->amount;
        //     } elseif ($hasTestPrint) {
        //         $shipping_with_test_print += $testPrintShipping;
        //     } elseif ($hasRegularPrint) {
        //         $shipping_with_test_print += $this->getShippingCharge()->amount;
        //     }
        //     return $shipping_with_test_print;
        // }

        // If no test print items, use the new dynamic shipping calculation
        $cartShippingService = new CartShippingService();
        
        // Convert cart items to the format expected by CartShippingService
        $cartItems = [];
        foreach ($cart->items as $item) {
            $cartItems[] = [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'product_type' => $item->product_type,
                'is_test_print' => $item->is_test_print // Add this field
            ];
        }
        
        // Log cart items being sent to CartShippingService
        Log::info('Cart items being sent to CartShippingService:', [
            'cart_items' => $cartItems
        ]);
        
        // Get shipping options from CartShippingService
        $shippingOptions = $cartShippingService->calculateShipping($cartItems);
        
        // Log shipping options for debugging
        Log::info('Shipping options from CartShippingService:', [
            'shipping_options' => $shippingOptions,
            'cart_items_count' => count($cartItems)
        ]);
        
        // Auto-select the appropriate shipping option
        $selectedShipping = null;
        
        // Auto-select Australia Post snail_mail if available
        $auspostSnailOption = collect($shippingOptions)->first(function($option) {
            return $option['carrier'] === 'auspost' && $option['service'] === 'snail_mail';
        });
        
        if ($auspostSnailOption) {
            $selectedShipping = $auspostSnailOption;
        } else {
            // Fallback: Select first option
            $selectedShipping = $shippingOptions[0] ?? null;
        }
        
        // Store the auto-selected shipping in session
        if ($selectedShipping) {
            session([
                'selected_shipping' => [
                    'carrier' => $selectedShipping['carrier'],
                    'service' => $selectedShipping['service'],
                    'price' => (float) $selectedShipping['price']
                ]
            ]);
            return (float) $selectedShipping['price'];
        }
        
        // Return 0 if no shipping options are available
        return 0;
    }

    public function getProductDetailsByType($product_id, $product_type)
    {
        switch ($product_type) {
            case 'shop':
                $product = Product::whereId($product_id)->first();
                break;
            case 'gift_card':
                $product = GiftCardCategory::whereId($product_id)->first();
                break;
            case 'photo_for_sale':
                $product = PhotoForSaleProduct::whereId($product_id)->first();
                break;
            case 'hand_craft':
                $product = HandCraftProduct::whereId($product_id)->first();
                break;
            default:
                $product = null;
                break;
        }
        return $product;
    }


    public function getProductSalePrice($product_id)
    {
        $currentDate = Carbon::now()->timezone(config('app.timezone'))->format('Y-m-d');
        $product_price = null;

        $sale_price = product_sale::where('sale_start_date', '<=', $currentDate)->where('sale_end_date', '>=', $currentDate)->where('product_id', $product_id)->first();

        if (isset($sale_price) && !empty($sale_price)) {
            $product_price = $sale_price->sale_price;
        }
        return $product_price;
    }


    public function getShippingCharge()
    {
        $shipping = Shipping::first();
        return $shipping;
    }

    public function getTestPrintShippingCharge()
    {
        $shipping = Shipping::where('is_test_print', '1')->first();
        return $shipping;
    }


    public function getOrderTotal($OrderNumber)
    {

        $order = Order::where(["order_number" => $OrderNumber])->with('orderDetails.product')->first();
        $data = [];

        if (!$order) {
            return 0;
        }

        $eligibleSubtotal = 0;
        $giftCardSubtotal = 0;

        foreach ($order->orderDetails as $item) {

            if ($item->product_type == 'gift_card' || $item->product_type == 'photo_for_sale' || $item->product_type == 'hand_craft') {
                $product_price = $item->product_price;
            } else {

                $currentDate = Carbon::now();
                $currentDate = date('Y-m-d', strtotime($currentDate->toDateTimeString()));

                $sale_price = product_sale::where('sale_start_date', '<=', $currentDate)->where('sale_end_date', '>=', $currentDate)->where('product_id', $item->product_id)->first();

                if (isset($sale_price) && !empty($sale_price)) {
                    $product_price = $sale_price->sale_price;
                } else {
                    $product_price = $item->product->product_price ?? $item->product_price;
                }
            }
            $lineTotal = $product_price * $item->quantity;
            if ($item->product_type === 'gift_card') {
                $giftCardSubtotal += $lineTotal;
            } else {
                $eligibleSubtotal += $lineTotal;
            }
        }

        $subtotal = $eligibleSubtotal + $giftCardSubtotal;

        $couponCode = $order->coupon_code;
        $discount = (float)($order->discount ?? 0);
        $coupon_code = $couponCode;
        $coupon_id = $order->coupon_id ?? null;

        if ($couponCode && $discount == 0 && $eligibleSubtotal > 0) {
            $coupon = Coupon::where('code', $couponCode)->where('is_active', true)->first();
            if ($coupon) {
                if ($coupon->type == '1') {
                    $discount = ($eligibleSubtotal * $coupon->amount) / 100;
                } elseif ($coupon->type == '0') {
                    $discount = $coupon->amount;
                }
                // Ensure the discount does not exceed eligible subtotal
                $discount = min($discount, $eligibleSubtotal);
                $coupon_id = $coupon->id;
            }
        }

        // Calculate the total after applying the discount
        $totalAfterDiscount = max(0, $eligibleSubtotal - $discount);
        $shipping = $this->getShippingCharge();

        if ($shipping->status == "1" && isset($order->shipping_charge) && !empty($order->shipping_charge)) {
            $shippingCharge = $order->shipping_charge; // Example shipping charge
        } else {
            $shippingCharge = 0;
        }

        $eligiblePayableForGiftCard = $totalAfterDiscount + $shippingCharge;
        $totalAfterShipping = $giftCardSubtotal + $eligiblePayableForGiftCard;
        $gift_card_discount = (float)($order->gift_card_discount ?? 0);
        $finalTotal = max(0, $totalAfterShipping - $gift_card_discount);

        $data = [
            'subtotal' => $subtotal,
            'total' => $finalTotal,
            'total_before_gift_card' => $totalAfterShipping,
            'coupon_discount' => $discount,
            'coupon_code' => $coupon_code,
            'coupon_id' => $coupon_id,
            'shippingCharge' => $shippingCharge,
            'gift_card_code' => $order->gift_card_code ?? null,
            'gift_card_id' => $order->gift_card_id ?? null,
            'gift_card_discount' => $gift_card_discount,
        ];
        return $data;
    }

    public function autoAppliedCoupon($productId = null, $productCategoryId = null, $cartCount = null)
    {
        $CartTotal = $this->getCartTotal();
        $eligibleSubtotal = (float)($CartTotal['eligible_subtotal'] ?? 0);

        // Coupons cannot auto-apply if cart has no eligible physical/non-gift-card items
        if ($eligibleSubtotal <= 0) {
            Session::forget('coupon');
            return false;
        }

        $currentDate = Carbon::now()->toDateString();
        $cartCount = (int)$cartCount;

        // Fetch the applicable coupon
        $coupon = Coupon::where('is_active', '1')
            ->where('auto_applied', '1')
            ->where('start_date', '<=', $currentDate)
            ->where('qty', '<=', $cartCount)
            ->where('end_date', '>=', $currentDate)
            ->where(function ($query) use ($eligibleSubtotal) {
                $query->where('minimum_spend', '<=', $eligibleSubtotal)
                    ->orWhere('minimum_spend', 0.00); // Include 0.00 as valid
            })
            ->where(function ($query) use ($eligibleSubtotal) {
                $query->where('maximum_spend', '>=', $eligibleSubtotal)
                    ->orWhere('maximum_spend', 0.00); // Include 0.00 as valid
            })
            ->where(function ($query) use ($productCategoryId) {
                $query->whereNull('product_category')
                    ->orWhereRaw('FIND_IN_SET(?, product_category)', [$productCategoryId]);
            })
            ->where(function ($query) use ($productId) {
                $query->whereNull('products')
                    ->orWhereRaw('FIND_IN_SET(?, products)', [$productId]);
            })
            ->orderByDesc('qty')
            ->first();

        // If a coupon is found, calculate the discount
        if ($coupon) {
            $amount = 0;

            // Load current cart items (needed for leave-first/rest category rule)
            if (Auth::check() && !empty(Auth::user())) {
                $cart = Cart::where('user_id', Auth::user()->id)->with('items.product')->first();
            } else {
                $session_id = Session::getId();
                $cart = Cart::where('session_id', $session_id)->with('items.product')->first();
            }

            // Slug rule: when toggle enabled AND slug + type/value filled, apply "leave first, rest discount"
            $slugRuleActive = ($coupon->rule_enabled ?? false)
                && !empty($coupon->rule_apply_slug)
                && in_array($coupon->rule_rest_discount_type ?? null, ['percent', 'amount'], true)
                && isset($coupon->rule_rest_discount_value) && $coupon->rule_rest_discount_value !== '' && $coupon->rule_rest_discount_value !== null
                && $coupon->is_gift_card != '1';

            if ($slugRuleActive && $cart) {
                $categoryBySlug = ProductCategory::where('slug', $coupon->rule_apply_slug)
                    ->orWhere('id', $coupon->rule_apply_slug)
                    ->first();

                if ($categoryBySlug) {
                    // Keep same "Only Category" enforcement as applyCoupon for toggle-enabled coupons:
                    // if product_category is set, all cart items must belong to those categories.
                    if (!empty($coupon->product_category)) {
                        $couponCategories = explode(',', $coupon->product_category);
                        $couponCategories = array_map('strval', $couponCategories);

                        foreach ($cart->items as $item) {
                            if ($item->product_type == 'gift_card') {
                                $productCategory = '6'; // gift card category mapping
                            } elseif ($item->product && $item->product->category_id) {
                                $productCategory = (string)$item->product->category_id;
                            } else {
                                continue;
                            }

                            if (!in_array((string)$productCategory, $couponCategories)) {
                                Session::forget('coupon');
                                return false;
                            }
                        }
                    }

                    $slugItems = $cart->items->filter(function ($item) use ($categoryBySlug) {
                        return $item->product_type !== 'gift_card'
                            && $item->product_type !== 'photo_for_sale'
                            && $item->product_type !== 'hand_craft'
                            && $item->product
                            && (string)$item->product->category_id === (string)$categoryBySlug->id;
                    })->sortBy('id')->values();

                    $leaveFirst = ($coupon->rule_leave_first ?? true);

                    if ($leaveFirst && ($slugItems->count() < 2 ? ($slugItems[0]->quantity < 2) : false) ) {
                        Session::forget('coupon');
                        return false;
                    }

                    $slugExtraDiscount = 0;

                    foreach ($slugItems as $index => $item) {
                        $itemTotal = $this->getCartItemTotalForCoupon($item, $index);

                        if ($coupon->rule_rest_discount_type === 'percent') {
                            $itemDiscount = ($itemTotal * (float)$coupon->rule_rest_discount_value) / 100;
                        } else {
                            $itemDiscount = min((float)$coupon->rule_rest_discount_value * $item->quantity, $itemTotal);
                        }

                        $slugExtraDiscount += $itemDiscount;
                    }

                    $amount = $slugExtraDiscount;
                }
            }

            // Fallback to normal coupon type logic if slug-rule is off or yields 0
            if ($amount == 0) {
                if ($coupon->type == "0") {
                    $amount = min((float)$coupon->amount, $eligibleSubtotal); // Fixed amount discount
                } elseif ($coupon->type == "1") {
                    $amount = ($coupon->amount / 100) * $eligibleSubtotal; // Percentage discount applied ONLY on eligible items
                }
            }
            $amount = min($amount, $eligibleSubtotal);
            // Increment usage count if maximum usage is not exceeded
            if ($coupon->use_limit === null || $coupon->used < $coupon->use_limit) {
                // \Log::info($coupon->used);    
                // \Log::info($coupon->use_limit);    
                // $coupon->used++;
                $coupon->save();

                // Store coupon details in the session
                Session::put('coupon', [
                    'code' => $coupon->code,
                    'discount_amount' => $amount,
                ]);

                return true; // Coupon successfully applied
            } else {
                // Handle case when coupon usage limit is reached
                Session::forget('coupon');
                return false;
            }
        }

        // No coupon found, clear session
        Session::forget('coupon');
        return false;
    }

    /**
     * Line total for a cart item (used by slug-rule auto-applied coupons only).
     */
    protected function getCartItemTotalForCoupon($item , $index)
    {
        if ($item->product_type === 'gift_card' || $item->product_type === 'photo_for_sale' || $item->product_type === 'hand_craft') {
            $product_price = $item->product_price;
        } else {
            $currentDate = date('Y-m-d');

            $sale_price = product_sale::where('sale_start_date', '<=', $currentDate)
                ->where('sale_end_date', '>=', $currentDate)
                ->where('product_id', $item->product_id)
                ->first();

            if (!empty($item->is_test_print) && (string)$item->is_test_print === '1') {
                $product_price = $item->test_print_price;
            } else {
                if (isset($sale_price) && !empty($sale_price)) {
                    $product_price = $sale_price->sale_price;
                } else {
                    if (isset($item->is_package) && !empty($item->is_package) && (string)$item->is_package === '1') {
                        $product_price = $item->package_price;
                    } else {
                        $product_price = $item->product->product_price;
                    }
                }
            }
        }

        if (isset($item->is_package) && !empty($item->is_package) && (string)$item->is_package === '1') {
            return $product_price;
        }

        if ($index === 0) {
            return $product_price * ($item->quantity-1);
        }

        return $product_price * $item->quantity;
    }



    public function checkAuthUserAddress()
    {
        $user_details = UserDetails::where('user_id', Auth::user()->id)->first();
        if (isset($user_details) && !empty($user_details)) {
            return true;
        } else {
            return false;
        }
    }

    public function getProductStock($slug, $product_id)
    {
        $category_data = ProductCategory::where('slug', $slug)->first();

        if ($category_data) {
            $category_data->load(['getProductStock' => function ($query) use ($product_id) {
                $query->where('product_id', $product_id);
            }]);
        }
        if ($category_data) {
            return $category_data;
        } else {
            return [];
        }
    }

    
    public function addWaterMark($url)
    {
        // Extract the filename
        $fileName = basename($url);

        // Define paths
        $testPrintPath = public_path('testprint/');
        $watermarkPath = public_path('assets/images/order_images/watermark.png');

        // Ensure the testprint directory exists
        if (!file_exists($testPrintPath)) {
            mkdir($testPrintPath, 0777, true);
        }

        // Download the image
        $imagePath = $testPrintPath . $fileName;
        
        // Create stream context to disable SSL verification (for development)
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);
        
        file_put_contents($imagePath, file_get_contents($url, false, $context));

        // Load the image with Intervention Image
        $img = Image::make($imagePath);

        // Load and resize watermark
        $watermark = Image::make($watermarkPath)->resize($img->width(), $img->height());

        // Apply watermark
        $img->insert($watermark, 'top-left');

        // Generate new filename
        $outputImageName = 'watermarked_' . uniqid() . '_' . pathinfo($fileName, PATHINFO_FILENAME) . '.jpg';
        $outputImagePath = $testPrintPath . $outputImageName;

        // Save the watermarked image
        $img->save($outputImagePath);

        // Return the relative path for database storage
        return 'testprint/' . $outputImageName;
    }

    public function getPackageProductDetails($package_product_id){
        $product = Product::where('id', $package_product_id)->first();
        return $product;
    }
}
