@extends('front-end.layout.main')
@section('styles')
<style>
    html,
    body,
    .main-page {
        background-color: #FAF7F0 !important;
        color: #303632 !important;
    }

    .v3-forgot-section {
        background-color: #FAF7F0 !important;
        padding: clamp(24px, 3vw, 36px) 0 clamp(48px, 5vw, 72px) !important;
        font-family: 'Figtree', 'DM Sans', sans-serif;
    }

    .v3-forgot-section > .container {
        max-width: 1600px !important;
        margin: 0 auto !important;
        padding: 0 clamp(16px, 4vw, 48px) !important;
    }

    .v3-forgot-card {
        max-width: 520px;
        margin: 0 auto;
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 18px 44px rgba(48, 54, 50, 0.08);
    }

    .v3-forgot-header {
        background: #506B5B;
        border-bottom: 3px solid #E1B1BA;
        padding: 20px 28px;
    }

    .v3-forgot-header h2 {
        margin: 0;
        font-family: 'Marcellus', Georgia, serif;
        font-size: 24px;
        font-weight: 400;
        color: #FFFFFF;
    }

    .v3-forgot-body {
        padding: 26px 28px 30px;
        background: #FFFFFF;
    }

    .v3-forgot-desc {
        color: #4F5852;
        font-size: 14.5px;
        line-height: 1.6;
        margin: 0 0 20px;
    }

    .v3-forgot-section .coupon-wrapper {
        background-color: #E3EAE4 !important;
        border: 1px solid rgba(80, 107, 91, 0.35) !important;
        border-left: 4px solid #506B5B !important;
        border-radius: 8px !important;
        color: #1F4A37 !important;
        padding: 11px 14px !important;
        margin-bottom: 18px !important;
    }

    .v3-forgot-section .coupon-wrapper p {
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        background-color: transparent !important;
        color: #1F4A37 !important;
        font-size: 14px !important;
        font-weight: 500 !important;
    }

    .v3-forgot-error {
        background: #FDF2F2;
        border: 1px solid #F5C2C7;
        color: #9B2C2C;
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 13.5px;
        margin-top: 8px;
    }

    .v3-forgot-field {
        margin-bottom: 18px;
    }

    .v3-forgot-field label {
        display: block;
        color: #303632 !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        margin-bottom: 7px !important;
    }

    .v3-forgot-field input[type="text"],
    .v3-forgot-field input[type="email"] {
        width: 100% !important;
        background: #FFFFFF !important;
        color: #303632 !important;
        border: 1px solid #C8D2CB !important;
        border-radius: 8px !important;
        padding: 11px 14px !important;
        font-size: 14.5px !important;
        box-shadow: none !important;
        transition: border-color 0.2s ease !important;
    }

    .v3-forgot-field input[type="text"]:focus,
    .v3-forgot-field input[type="email"]:focus {
        outline: none !important;
        border-color: #506B5B !important;
        box-shadow: 0 0 0 3px rgba(80, 107, 91, 0.14) !important;
    }

    .v3-forgot-field input::placeholder {
        color: #8A948D !important;
    }

    .v3-forgot-section button.reset_password {
        width: 100% !important;
        background-color: #526F60 !important;
        color: #FFFFFF !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 12px 22px !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        transition: background-color 0.2s ease !important;
    }

    .v3-forgot-section button.reset_password:hover {
        background-color: #354D40 !important;
    }

    .v3-forgot-back {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #F0EBE0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .v3-forgot-back a {
        color: #506B5B;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
    }

    .v3-forgot-back a:hover {
        color: #87374D;
        text-decoration: underline;
    }

    @media (max-width: 575px) {
        .v3-forgot-header {
            padding: 16px 20px;
        }
        .v3-forgot-body {
            padding: 20px 18px 24px;
        }
    }
</style>
@endsection
@section('content')
<section class="v3-forgot-section lost-your-password">
    <h1 class="seo-visually-hidden">Forgot Password</h1>
    <div class="container">
        <div class="v3-forgot-card">
            <div class="v3-forgot-header">
                <h2>Lost your password?</h2>
            </div>
            <div class="v3-forgot-body">
                <form action="{{route('forgot-save')}}" method="post" id="forgot-form" class="lost_reset_password">
                    @csrf

                    @if(Session::has('success'))
                    <div class="coupon-wrapper">
                        <p class="text-center">{{Session::get('success')}}</p>
                    </div>
                    @endif

                    <p class="v3-forgot-desc">
                        Please enter your email address. You will receive a link to create a new password via email.
                    </p>

                    <div class="v3-forgot-field">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="email" placeholder="Enter your email address">

                        @if($errors->has('email'))
                            <div class="v3-forgot-error">{{ $errors->first('email') }}</div>
                        @endif

                        @if(Session::has('error'))
                            <div class="v3-forgot-error">{{ Session::get('error') }}</div>
                        @endif
                    </div>

                    <div>
                        <button type="submit" class="reset_password" value="Reset password">Send Reset Link</button>
                    </div>

                    <div class="v3-forgot-back">
                        <a href="{{ url('/') }}">&larr; Back to Home</a>
                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#login-form">Back to Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
@section('scripts')
@endsection
