@extends('front-end.layout.main')
@section('styles')
<style>
    html,
    body,
    .main-page,
    section.sans-ser {
        background-color: #FFFFFF !important;
        color: #303632 !important;
        font-family: 'Figtree', 'DM Sans', sans-serif;
    }

    section.sans-ser {
        padding: 24px 0 64px !important;
    }

    section.sans-ser .container {
        width: 100% !important;
        max-width: 1600px !important;
        padding: 0 clamp(24px, 5vw, 96px) !important;
        margin: 0 auto !important;
    }

    .been-orders {
        max-width: 680px;
        margin: 0 auto !important;
        padding: 0 !important;
        text-align: center;
    }

    .thankyou-v3-card {
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 18px;
        padding: clamp(30px, 4.5vw, 48px) clamp(22px, 4vw, 44px);
        box-shadow: 0 18px 44px rgba(41, 39, 37, 0.06);
    }

    .thankyou-v3-icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: #E3EAE4;
        border: 1px solid #C8D2CB;
        color: #506B5B;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 18px;
    }

    .been-orders h5 {
        font-family: 'Marcellus', serif !important;
        font-size: clamp(28px, 3vw, 38px) !important;
        font-weight: 400 !important;
        color: #292725 !important;
        line-height: 1.2 !important;
        margin: 0 0 18px 0 !important;
        letter-spacing: -0.01em;
    }

    .shortly {
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        padding: 24px 22px;
        margin: 0;
        border-radius: 12px;
    }

    .shortly h1 {
        display: inline-block;
        font-size: 12px;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #354D40;
        background: #E3EAE4;
        padding: 6px 14px;
        border-radius: 999px;
        font-weight: 700;
        margin: 0 0 14px 0;
    }

    .shortly span {
        font-size: clamp(17px, 2vw, 20px);
        margin-bottom: 8px;
        display: block;
        color: #292725;
        font-weight: 700;
        line-height: 1.4;
    }

    .shortly span strong {
        color: #506B5B;
    }

    .shortly p {
        font-size: 15px;
        color: #4F5852;
        margin-bottom: 0;
        line-height: 1.55;
    }

    .been-orders a.thank-you-cls {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 26px !important;
        background: #506B5B !important;
        color: #FFFFFF !important;
        border: 1px solid #506B5B !important;
        border-radius: 10px !important;
        padding: 13px 32px !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        transition: background-color 0.2s ease, transform 0.15s ease;
    }

    .been-orders a.thank-you-cls:hover {
        background: #354D40 !important;
        border-color: #354D40 !important;
        color: #FFFFFF !important;
    }

    @media (max-width: 767px) {
        section.sans-ser .container {
            padding: 0 18px !important;
        }
    }
</style>
@endsection
@section('content')
<section class="sans-ser">
    <div class="container">
        <div class="been-orders">
            <div class="thankyou-v3-card">
                <div class="thankyou-v3-icon" aria-hidden="true">
                    <i class="fas fa-check"></i>
                </div>
                <h5>Thank you for your order</h5>
                <div class="shortly">
                    <h1>ORDER CONFIRMATION</h1>
                    <span>Your order <strong>#{{$order_number->order_number}}</strong> has been successful!</span>
                    <p>Thank you for choosing Shadows Photo Printing.</p>
                </div>
                <a class="thank-you-cls" href="{{ url('shop') }}">Back to shop</a>
            </div>
        </div>
    </div>
</section>
@endsection
@section('scripts')
@if(!empty($purchaseData))
<script>
    (function() {
        var purchasePayload = @json($purchaseData);
        if (!purchasePayload || !purchasePayload.transaction_id) return;
        var storageKey = 'gtm_purchased_' + purchasePayload.transaction_id;
        try {
            if (localStorage.getItem(storageKey) === '1') return;
            localStorage.setItem(storageKey, '1');
        } catch (e) {}
        if (typeof window.dypPushEcommerce === 'function') {
            window.dypPushEcommerce('purchase', purchasePayload);
        }
    })();
</script>
@endif
@endsection
