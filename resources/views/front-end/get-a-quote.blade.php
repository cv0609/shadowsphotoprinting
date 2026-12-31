@extends('front-end.layout.main')

@section('styles')
<style>
    /* V3 Get a Quote Page */
    .v3-quote-banner {
        position: relative;
        width: 100%;
        min-height: 240px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: linear-gradient(135deg, #527364 0%, #49685A 55%, #3B5549 100%);
        border-bottom: 3px solid #E1B1BA;
        padding: 40px 16px;
        text-align: center;
    }

    .v3-quote-banner-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
    }

    .v3-quote-banner-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .v3-quote-banner-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(73, 104, 90, 0.84) 0%, rgba(59, 85, 73, 0.88) 100%);
        z-index: 1;
    }

    .v3-quote-banner-content {
        position: relative;
        z-index: 2;
        max-width: 720px;
        margin: 0 auto;
    }

    .v3-quote-eyebrow {
        display: inline-block;
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #DCE7E0;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 14px;
    }

    .v3-quote-banner-content h1 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 42px;
        font-weight: 400;
        color: #FFFFFF !important;
        margin: 0 0 10px;
        line-height: 1.15;
        letter-spacing: 0.4px;
    }

    .v3-quote-banner-subtitle {
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 15.5px;
        color: #EAEFE9;
        margin: 0;
        line-height: 1.55;
    }

    .v3-quote-section {
        background-color: #FAF7F0;
        padding: 52px 0 72px;
    }

    .v3-quote-card {
        max-width: 820px;
        margin: 0 auto;
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 16px;
        padding: 36px 40px 40px;
        box-shadow: 0 14px 36px rgba(20, 26, 22, 0.06);
        font-family: 'Figtree', 'DM Sans', sans-serif;
    }

    .v3-quote-card-head {
        padding-bottom: 20px;
        margin-bottom: 26px;
        border-bottom: 1px solid #ECE7DC;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .v3-quote-card-head h2 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 25px;
        font-weight: 400;
        color: #1F4A37;
        margin: 0 0 4px;
    }

    .v3-quote-card-head p {
        font-size: 14px;
        color: #5E6862;
        margin: 0;
    }

    .v3-quote-alert-success {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #E9F2EC;
        border: 1px solid #B7D4C0;
        color: #1F4A37;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 24px;
        font-size: 14.5px;
        font-weight: 500;
    }

    .v3-quote-alert-success i {
        font-size: 18px;
        color: #2E6B47;
        flex-shrink: 0;
    }

    .v3-quote-field {
        margin-bottom: 20px;
    }

    .v3-quote-field label {
        display: block;
        font-size: 13.5px;
        font-weight: 600;
        color: #303632;
        margin-bottom: 7px;
    }

    .v3-quote-field input,
    .v3-quote-field textarea {
        width: 100%;
        background: #FFFFFF;
        border: 1px solid #D5CEC0;
        border-radius: 8px;
        padding: 11px 14px;
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 14.5px;
        color: #1F2421;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        box-sizing: border-box;
    }

    .v3-quote-field input::placeholder,
    .v3-quote-field textarea::placeholder {
        color: #8E9892;
    }

    .v3-quote-field input:focus,
    .v3-quote-field textarea:focus {
        outline: none;
        border-color: #506B5B;
        box-shadow: 0 0 0 3px rgba(80, 107, 91, 0.14);
    }

    .v3-quote-field textarea {
        min-height: 140px;
        resize: vertical;
        line-height: 1.55;
    }

    .v3-quote-field .text-danger {
        display: block;
        font-size: 12.5px;
        margin-top: 6px;
    }

    .v3-quote-submit-wrap {
        margin-top: 8px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .v3-quote-submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background-color: #506B5B;
        color: #FFFFFF;
        border: 1px solid #506B5B;
        border-radius: 8px;
        padding: 13px 32px;
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease;
    }

    .v3-quote-submit-btn:hover:not(:disabled) {
        background-color: #354D40;
        border-color: #354D40;
    }

    .v3-quote-submit-btn:disabled {
        opacity: 0.75;
        cursor: not-allowed;
    }

    @media (max-width: 767px) {
        .v3-quote-banner {
            min-height: 200px;
            padding: 40px 16px;
        }

        .v3-quote-banner-content h1 {
            font-size: 28px;
        }

        .v3-quote-banner-subtitle {
            font-size: 14px;
        }

        .v3-quote-section {
            padding: 28px 0 48px;
        }

        .v3-quote-card {
            padding: 24px 18px 28px;
            border-radius: 12px;
        }

        .v3-quote-card-head h2 {
            font-size: 21px;
        }

        .v3-quote-submit-wrap {
            justify-content: stretch;
        }

        .v3-quote-submit-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<section class="v3-quote-banner">
    @if(!empty($page_content['get_a_quote_banner']))
        <div class="v3-quote-banner-bg">
            @foreach ($page_content['get_a_quote_banner'] as $quote_image)
                <img src="{{ asset($quote_image) }}" alt="{{ pathinfo($quote_image, PATHINFO_FILENAME) }}">
            @endforeach
        </div>
        <div class="v3-quote-banner-overlay" aria-hidden="true"></div>
    @endif
    <div class="container">
        <div class="v3-quote-banner-content">
            <span class="v3-quote-eyebrow">Bulk &amp; Custom Orders</span>
            <h1>{{ $page_content['get_a_quote_banner_title'] }}</h1>
            <p class="v3-quote-banner-subtitle">Need custom print sizes, bulk pricing, or a tailored order? Send us your details and we’ll get back to you promptly.</p>
        </div>
    </div>
</section>

<section class="v3-quote-section">
    <div class="container">
        <div class="v3-quote-card">
            <div class="v3-quote-card-head">
                <div>
                    <h2>Request a Custom Quote</h2>
                    <p>Fill out the form below and our team will reply with pricing and turnaround details.</p>
                </div>
            </div>

            @if(Session::has('success'))
                <div class="v3-quote-alert-success" role="alert">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <span>{{ Session::get('success') }}</span>
                </div>
            @endif

            <form id="submitForm" action="{{ route('send-quote') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <div class="v3-quote-field">
                            <label for="name">First Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="off" placeholder="First Name">
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="v3-quote-field">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" autocomplete="off" placeholder="Last Name">
                            @error('last_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="v3-quote-field">
                            <label for="email">Email</label>
                            <input type="text" id="email" name="email" value="{{ old('email') }}" autocomplete="off" placeholder="Email">
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="v3-quote-field">
                            <label for="phone_number">Phone Number</label>
                            <input type="number" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" autocomplete="off" placeholder="Phone Number">
                            @error('phone_number')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="v3-quote-field">
                            <label for="requested">Requested Size to be printed</label>
                            <input type="text" id="requested" name="requested" value="{{ old('requested') }}" autocomplete="off" placeholder="For Example: 10&quot; x 10&quot;">
                            @error('requested')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="v3-quote-field">
                            <label for="message">Message*</label>
                            <textarea id="message" name="message" rows="6" cols="40" autocomplete="off" placeholder="Tell us about your quantity, paper/finish preference, or any special requirements...">{{ old('message') }}</textarea>
                            @error('message')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="v3-quote-submit-wrap">
                    <button type="submit" id="submitBtn" class="v3-quote-submit-btn">
                        <span class="v3-quote-btn-text">Get a Quote</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@section('scripts')
    <script>
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 1200,
            });
        }

        if (typeof $ !== 'undefined' && $.fn.slick && $('.fade-slider').length) {
            $('.fade-slider').slick({
                autoplay: true,
                dots: true,
                infinite: true,
                speed: 500,
                fade: true,
                cssEase: 'linear'
            });
        }

        (function () {
            var form = document.getElementById('submitForm');
            var btn = document.getElementById('submitBtn');
            if (!form || !btn) return;
            form.addEventListener('submit', function () {
                if (btn.disabled) return;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Sending...</span>';
            });
        })();
    </script>
@endsection
