<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Shadows Affordable Memories</title>
    <style>
        @media only screen and (max-width: 620px) {
            .email-outer {
                padding: 16px 10px !important;
            }

            .email-body-cell {
                padding: 24px 18px 20px !important;
            }

            .email-banner-cell {
                padding: 22px 18px !important;
            }

            .email-footer-cell {
                padding: 20px 18px !important;
            }

            .addr-col {
                display: block !important;
                width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-bottom: 12px !important;
            }
        }
    </style>
</head>

@php
    use Carbon\Carbon;
    $date = Carbon::parse($order->created_at ?? '');
    $order_date = $date->format('F j, Y');
    $CartService = app(App\Services\CartService::class);
    $billing = $order->orderBillingShippingDetails ?? null;
    $ordersMail = config('mail.orders_address') ?: env('ORDERS_MAIL');
@endphp

<body style="margin: 0; padding: 0; background-color: #FAF7F0; font-family: 'DM Sans', 'Segoe UI', Arial, sans-serif; color: #303632; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" class="email-outer" style="background-color: #FAF7F0; padding: 30px 14px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 640px; width: 100%; background-color: #FFFFFF; border: 1px solid #E4DEC9; border-radius: 16px; overflow: hidden; box-shadow: 0 14px 36px rgba(48, 54, 50, 0.08);">

                    <!-- 1. Email Header (Clean White + Prominent Centered Logo) -->
                    <tr>
                        <td align="center" style="background-color: #FFFFFF; padding: 26px 24px 22px; border-bottom: 1px solid #EFECE2;">
                            <a href="{{ url('/') }}" target="_blank" style="text-decoration: none; display: inline-block;">
                                <img src="{{ asset('assets/images/logo-shadows-v3.png') }}?v=4" alt="Shadows Affordable Memories" style="max-width: 195px; width: 100%; height: auto; display: block; border: 0;">
                            </a>
                        </td>
                    </tr>

                    <!-- 2. Title Section (Dark Forest-Green Banner) -->
                    <tr>
                        <td align="center" class="email-banner-cell" style="background-color: #354D40; background-image: linear-gradient(135deg, #506B5B 0%, #354D40 100%); border-bottom: 3px solid #E1B1BA; padding: 26px 30px;">
                            <h1 style="margin: 0; font-family: Georgia, 'Times New Roman', serif; font-size: 27px; font-weight: 400; color: #FFFFFF; letter-spacing: 0.01em; line-height: 1.25;">
                                Thank You for Your Order
                            </h1>
                            <p style="margin: 7px 0 0; font-size: 13.5px; color: #DCE7E0; letter-spacing: 0.02em; line-height: 1.4;">
                                Affordable Memories, Beautiful Prints
                            </p>
                        </td>
                    </tr>

                    <!-- 3. Main Content -->
                    <tr>
                        <td class="email-body-cell" style="padding: 30px 32px 26px; background-color: #FFFFFF;">
                            <p style="margin: 0 0 12px; font-size: 16px; font-weight: 600; color: #292725; line-height: 1.45;">
                                Hi {{ $billing->fname ?? 'there' }},
                            </p>

                            <p style="margin: 0 0 10px; font-size: 14.5px; color: #303632; line-height: 1.65;">
                                Your order has been received and is now being processed. Your order details are shown below for your reference:
                            </p>

                            <p style="margin: 0 0 20px; font-size: 14px; color: #4F5852; line-height: 1.5;">
                                We will invoice your company.
                            </p>

                            <!-- Order Number Highlight Bar -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #E3EAE4; border: 1px solid #C8D2CB; border-left: 4px solid #506B5B; border-radius: 10px; margin: 0 0 22px;">
                                <tr>
                                    <td style="padding: 13px 16px;">
                                        <span style="font-family: Georgia, 'Times New Roman', serif; font-size: 18px; color: #253B2F; font-weight: 400;">
                                            Order #{{ $order->order_number ?? '' }}
                                        </span>
                                        @if(!empty($order_date))
                                            <span style="font-size: 13px; color: #4F5852; margin-left: 8px;">
                                                ({{ $order_date }})
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            <!-- 4. Order Items Table -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border: 1px solid #E4DEC9; border-radius: 10px; overflow: hidden; margin: 0 0 24px;">
                                <thead>
                                    <tr>
                                        <th align="left" style="padding: 12px 14px; background-color: #FAF7F0; border-bottom: 1px solid #E4DEC9; color: #292725; font-size: 13.5px; font-weight: 700;">
                                            Product
                                        </th>
                                        <th align="center" style="padding: 12px 10px; background-color: #FAF7F0; border-bottom: 1px solid #E4DEC9; color: #292725; font-size: 13.5px; font-weight: 700;">
                                            Qty
                                        </th>
                                        <th align="right" style="padding: 12px 14px; background-color: #FAF7F0; border-bottom: 1px solid #E4DEC9; color: #292725; font-size: 13.5px; font-weight: 700;">
                                            Price
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderDetails as $item)
                                        @php
                                            $product_detail = $CartService->getProductDetailsByType($item->product_id, $item->product_type);
                                            $product_sale_price = $CartService->getProductSalePrice($item->product_id);
                                            $photo_product_desc = $item->product_type == 'photo_for_sale' ? json_decode($item->product_desc) : null;
                                            $giftcard_product_desc = $item->product_type == 'gift_card' ? json_decode($item->product_desc) : null;
                                        @endphp
                                        <tr>
                                            <td style="padding: 12px 14px; border-bottom: 1px solid #EFECE2; color: #303632; font-size: 14px; line-height: 1.5;">
                                                @if($item->product_type == 'photo_for_sale')
                                                    <strong style="color: #292725;">{{ $product_detail->product_title ?? '' }}</strong>
                                                    <div style="font-size: 12.5px; color: #4F5852; margin-top: 3px;">
                                                        <strong>Size:</strong> {{ $photo_product_desc->photo_for_sale_size ?? '' }}<br>
                                                        <strong>Type:</strong> {{ $photo_product_desc->photo_for_sale_type ?? '' }}
                                                    </div>
                                                @elseif($item->product_type == 'gift_card')
                                                    <strong style="color: #292725;">{{ $product_detail->product_title ?? '' }}</strong>
                                                    <div style="font-size: 12.5px; color: #4F5852; margin-top: 3px;">
                                                        <strong>To:</strong> {{ $giftcard_product_desc->reciept_email ?? '' }}<br>
                                                        <strong>From:</strong> {{ $giftcard_product_desc->from ?? '' }}<br>
                                                        <strong>Message:</strong> {{ $giftcard_product_desc->giftcard_msg ?? '' }}
                                                    </div>
                                                @elseif($item->product_type == 'hand_craft')
                                                    <strong style="color: #292725;">{{ $product_detail->product_title ?? '' }}</strong>
                                                @else
                                                    <strong style="color: #292725;">{{ $item->product->product_title ?? '' }}</strong>
                                                @endif
                                            </td>
                                            <td align="center" style="padding: 12px 10px; border-bottom: 1px solid #EFECE2; color: #303632; font-size: 14px; white-space: nowrap;">
                                                {{ $item->quantity }}
                                            </td>
                                            <td align="right" style="padding: 12px 14px; border-bottom: 1px solid #EFECE2; color: #303632; font-size: 14px; font-weight: 600; white-space: nowrap;">
                                                @if($item->product_type == "gift_card" || $item->product_type == "photo_for_sale" || $item->product_type == "hand_craft")
                                                    ${{ number_format($item->product_price, 2) ?? 0 }}
                                                @else
                                                    ${{ isset($product_sale_price) && !empty($product_sale_price) ? number_format($product_sale_price, 2) : number_format($item->product->product_price, 2) }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach

                                    <tr>
                                        <th colspan="2" align="left" style="padding: 10px 14px; border-bottom: 1px solid #EFECE2; color: #4F5852; font-size: 13.5px; font-weight: 600;">
                                            Subtotal
                                        </th>
                                        <td align="right" style="padding: 10px 14px; border-bottom: 1px solid #EFECE2; color: #303632; font-size: 14px; font-weight: 600;">
                                            ${{ number_format($order->sub_total, 2) }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th colspan="2" align="left" style="padding: 10px 14px; border-bottom: 1px solid #EFECE2; color: #4F5852; font-size: 13.5px; font-weight: 600;">
                                            Shipping
                                        </th>
                                        <td align="right" style="padding: 10px 14px; border-bottom: 1px solid #EFECE2; color: #303632; font-size: 13.5px;">
                                            ${{ number_format($order->shipping_charge, 2) }} via Flat rate
                                        </td>
                                    </tr>

                                    @if(isset($order->coupon_code) && !empty($order->coupon_code))
                                        <tr>
                                            <th colspan="2" align="left" style="padding: 10px 14px; border-bottom: 1px solid #EFECE2; color: #354D40; font-size: 13.5px; font-weight: 600;">
                                                Discount ({{ $order->coupon_code }})
                                            </th>
                                            <td align="right" style="padding: 10px 14px; border-bottom: 1px solid #EFECE2; color: #2F6F44; font-size: 14px; font-weight: 600;">
                                                -${{ number_format($order->discount, 2) }}
                                            </td>
                                        </tr>
                                    @endif

                                    @if(isset($order->gift_card_code) && !empty($order->gift_card_code) && (float)$order->gift_card_discount > 0)
                                        <tr>
                                            <th colspan="2" align="left" style="padding: 10px 14px; border-bottom: 1px solid #EFECE2; color: #354D40; font-size: 13.5px; font-weight: 600;">
                                                Gift Card ({{ $order->gift_card_code }})
                                            </th>
                                            <td align="right" style="padding: 10px 14px; border-bottom: 1px solid #EFECE2; color: #2F6F44; font-size: 14px; font-weight: 600;">
                                                -${{ number_format($order->gift_card_discount, 2) }}
                                            </td>
                                        </tr>
                                    @endif

                                    <tr>
                                        <th colspan="2" align="left" style="padding: 10px 14px; border-bottom: 1px solid #E4DEC9; color: #4F5852; font-size: 13.5px; font-weight: 600;">
                                            Payment method
                                        </th>
                                        <td align="right" style="padding: 10px 14px; border-bottom: 1px solid #E4DEC9; color: #303632; font-size: 14px;">
                                            {{ ucfirst($order->payment_method) ?? '' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th colspan="2" align="left" style="padding: 13px 14px; background-color: #E3EAE4; color: #253B2F; font-size: 15px; font-weight: 700;">
                                            Total
                                        </th>
                                        <td align="right" style="padding: 13px 14px; background-color: #E3EAE4; color: #253B2F; font-size: 16px; font-weight: 700;">
                                            ${{ number_format($order->total, 2) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- 5. Billing & Shipping Address Cards -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 0 0 20px;">
                                <tr>
                                    <td valign="top" width="50%" class="addr-col" style="padding-right: 7px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FAF7F0; border: 1px solid #E4DEC9; border-radius: 10px;">
                                            <tr>
                                                <td style="padding: 14px 16px;">
                                                    <p style="margin: 0 0 8px; font-family: Georgia, 'Times New Roman', serif; font-size: 16px; color: #354D40;">
                                                        Billing Address
                                                    </p>
                                                    <p style="margin: 0; font-size: 13.5px; color: #4F5852; line-height: 1.6;">
                                                        {{ trim(($billing->fname ?? '') . ' ' . ($billing->lname ?? '')) }}<br>
                                                        @if(!empty($billing->company_name)){{ $billing->company_name }}<br>@endif
                                                        @if(!empty($billing->street1)){{ $billing->street1 }}<br>@endif
                                                        @if(!empty($billing->street2)){{ $billing->street2 }}<br>@endif
                                                        @if(!empty($billing->suburb) || !empty($billing->state) || !empty($billing->postcode))
                                                            {{ trim(($billing->suburb ?? '') . ' ' . ($billing->state ?? '') . ' ' . ($billing->postcode ?? '')) }}<br>
                                                        @endif
                                                        @if(!empty($billing->country_region)){{ $billing->country_region }}<br>@endif
                                                        @if(!empty($billing->phone)){{ $billing->phone }}<br>@endif
                                                        @if(!empty($billing->order_comments))<em>Note: {{ $billing->order_comments }}</em><br>@endif
                                                        @if(!empty($billing->email))
                                                            <a href="mailto:{{ $billing->email }}" style="color: #506B5B; text-decoration: underline;">{{ $billing->email }}</a>
                                                        @endif
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td valign="top" width="50%" class="addr-col" style="padding-left: 7px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FAF7F0; border: 1px solid #E4DEC9; border-radius: 10px;">
                                            <tr>
                                                <td style="padding: 14px 16px;">
                                                    <p style="margin: 0 0 8px; font-family: Georgia, 'Times New Roman', serif; font-size: 16px; color: #354D40;">
                                                        Shipping Address
                                                    </p>
                                                    <p style="margin: 0; font-size: 13.5px; color: #4F5852; line-height: 1.6;">
                                                        @if(!empty($billing->ship_fname) || !empty($billing->ship_lname))
                                                            {{ trim(($billing->ship_fname ?? '') . ' ' . ($billing->ship_lname ?? '')) }}<br>
                                                        @endif
                                                        @if(!empty($billing->ship_company)){{ $billing->ship_company }}<br>@endif
                                                        @if(!empty($billing->ship_street1)){{ $billing->ship_street1 }}<br>@endif
                                                        @if(!empty($billing->ship_street2)){{ $billing->ship_street2 }}<br>@endif
                                                        @if(!empty($billing->ship_suburb) || !empty($billing->ship_state) || !empty($billing->ship_postcode))
                                                            {{ trim(($billing->ship_suburb ?? '') . ' ' . ($billing->ship_state ?? '') . ' ' . ($billing->ship_postcode ?? '')) }}<br>
                                                        @endif
                                                        @if(!empty($billing->ship_country_region)){{ $billing->ship_country_region }}@endif
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            @if(!empty($ordersMail))
                                <p style="margin: 0; font-size: 13.5px; color: #4F5852; line-height: 1.6;">
                                    Questions about your order? Reply to this email or contact us at
                                    <a href="mailto:{{ $ordersMail }}" style="color: #506B5B; font-weight: 600; text-decoration: underline;">{{ $ordersMail }}</a>.
                                </p>
                            @endif
                        </td>
                    </tr>

                    <!-- 6. Clean, Minimal Footer -->
                    <tr>
                        <td align="center" class="email-footer-cell" style="background-color: #FAF7F0; border-top: 1px solid #E4DEC9; padding: 24px 30px;">
                            <p style="margin: 0 0 4px; font-size: 13.5px; font-weight: 600; color: #292725; line-height: 1.45;">
                                Need help?
                            </p>
                            <p style="margin: 0 0 14px; font-size: 12.5px; color: #4F5852; line-height: 1.55;">
                                If you need assistance with your order, simply reply to this email or visit our website.
                            </p>

                            <p style="margin: 0 0 3px; font-family: Georgia, 'Times New Roman', serif; font-size: 15px; color: #354D40; line-height: 1.4;">
                                Shadows Affordable Memories
                            </p>
                            <p style="margin: 0 0 8px; font-size: 12px; color: #6B726E; line-height: 1.4;">
                                Affordable Memories, Beautiful Prints
                            </p>
                            <p style="margin: 0 0 16px; font-size: 11.5px; color: #506B5B; font-weight: 600; letter-spacing: 0.02em; line-height: 1.4;">
                                Photo Prints &middot; Canvas Prints &middot; Scrapbook Pages
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top: 1px solid #E4DEC9;">
                                <tr>
                                    <td align="center" style="padding-top: 14px;">
                                        <p style="margin: 0 0 4px; font-size: 12px; color: #4F5852; line-height: 1.45;">
                                            <a href="{{ url('/') }}" target="_blank" style="color: #506B5B; font-weight: 600; text-decoration: none;">{{ parse_url(url('/'), PHP_URL_HOST) ?: 'shadowsphotoprinting.com.au' }}</a>
                                        </p>
                                        <p style="margin: 0; font-size: 11.5px; color: #7A827D; line-height: 1.45;">
                                            &copy; {{ date('Y') }} Shadows Affordable Memories &middot; Glenreagh, NSW, Australia
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
