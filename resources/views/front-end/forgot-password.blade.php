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
        padding: clamp(24px, 3vw, 40px) 0 clamp(48px, 5vw, 72px) !important;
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
        background: linear-gradient(135deg, #506B5B 0%, #354D40 100%);
        border-bottom: 2px solid #C8D2CB;
        padding: 20px 28px;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .v3-forgot-header-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #FAF7F0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex: 0 0 40px;
    }

    .v3-forgot-header h2 {
        margin: 0;
        font-family: 'Marcellus', Georgia, serif;
        font-size: 24px;
        font-weight: 400;
        color: #FFFFFF;
        line-height: 1.2;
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

    .v3-forgot-success-state {
        text-align: center;
        padding: 8px 4px 4px;
    }

    .v3-forgot-success-icon {
        width: 62px;
        height: 62px;
        border-radius: 50%;
        background: #E3EAE4;
        border: 1px solid #C8D2CB;
        color: #506B5B;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
    }

    .v3-forgot-success-state h3 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 24px;
        font-weight: 400;
        color: #292725;
        margin: 0 0 10px;
    }

    .v3-forgot-success-state p {
        color: #4F5852;
        font-size: 14.5px;
        line-height: 1.6;
        margin: 0 0 22px;
    }

    .v3-forgot-success-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background-color: #506B5B;
        color: #FFFFFF !important;
        border-radius: 8px;
        padding: 12px 22px;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none !important;
        transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }

    .v3-forgot-success-btn:hover {
        background-color: #354D40;
        color: #FFFFFF !important;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(53, 77, 64, 0.2);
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

    .v3-forgot-input-wrap {
        position: relative;
        width: 100%;
    }

    .v3-forgot-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #7A827D;
        font-size: 15px;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .v3-forgot-input-wrap:focus-within .v3-forgot-input-icon {
        color: #506B5B;
    }

    .v3-forgot-field input[type="text"],
    .v3-forgot-field input[type="email"] {
        width: 100% !important;
        background: #FFFFFF !important;
        color: #303632 !important;
        border: 1px solid #C8D2CB !important;
        border-radius: 8px !important;
        padding: 11px 14px 11px 42px !important;
        font-size: 14.5px !important;
        box-shadow: none !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    }

    .v3-forgot-field input[type="text"]:focus,
    .v3-forgot-field input[type="email"]:focus {
        outline: none !important;
        border-color: #506B5B !important;
        box-shadow: 0 0 0 3px rgba(80, 107, 91, 0.16) !important;
    }

    .v3-forgot-field input::placeholder {
        color: #8A948D !important;
    }

    .v3-forgot-section button.reset_password {
        width: 100% !important;
        background-color: #506B5B !important;
        color: #FFFFFF !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 12px 22px !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease !important;
    }

    .v3-forgot-section button.reset_password:hover {
        background-color: #354D40 !important;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(53, 77, 64, 0.2);
    }

    .v3-forgot-section button.reset_password:active {
        transform: translateY(0);
    }

    .v3-forgot-section button.reset_password:disabled,
    .v3-forgot-section button.reset_password.is-loading {
        opacity: 0.8 !important;
        cursor: not-allowed !important;
        transform: none !important;
        box-shadow: none !important;
    }

    .v3-forgot-back {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #EDE7D7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .v3-forgot-back a {
        color: #506B5B;
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .v3-forgot-back a:hover {
        color: #354D40;
        text-decoration: underline;
    }

    @media (max-width: 575px) {
        .v3-forgot-header {
            padding: 16px 18px;
            gap: 11px;
        }
        .v3-forgot-header-icon {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            font-size: 14px;
        }
        .v3-forgot-header h2 {
            font-size: 21px;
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
                <span class="v3-forgot-header-icon" aria-hidden="true">
                    <i class="fas fa-lock"></i>
                </span>
                <h2>Lost your password?</h2>
            </div>
            <div class="v3-forgot-body">
                @if(Session::has('success'))
                    <div class="v3-forgot-success-state">
                        <div class="v3-forgot-success-icon" aria-hidden="true">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                        <h3>Check Your Email</h3>
                        <p>{{ Session::get('success') }}</p>
                        <a href="javascript:void(0);" class="v3-forgot-success-btn" data-bs-toggle="modal" data-bs-target="#login-form">Back to Login</a>
                    </div>
                    <div class="v3-forgot-back">
                        <a href="{{ url('/') }}">&larr; Back to Home</a>
                        <a href="{{ route('forgot-password') }}">Try another email</a>
                    </div>
                @else
                    <form action="{{route('forgot-save')}}" method="post" id="forgot-form" class="lost_reset_password">
                        @csrf

                        <p class="v3-forgot-desc">
                            No worries! Enter your registered email address and we'll send you a link to reset your password.
                        </p>

                        <div class="v3-forgot-field">
                            <label for="email">Email Address</label>
                            <div class="v3-forgot-input-wrap">
                                <i class="far fa-envelope v3-forgot-input-icon" aria-hidden="true"></i>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="email" placeholder="Enter your email address">
                            </div>

                            @if($errors->has('email'))
                                <div class="v3-forgot-error">{{ $errors->first('email') }}</div>
                            @endif

                            @if(Session::has('error'))
                                <div class="v3-forgot-error">{{ Session::get('error') }}</div>
                            @endif
                        </div>

                        <div>
                            <button type="submit" id="forgot-submit-btn" class="reset_password" value="Reset password">Send Reset Link</button>
                        </div>

                        <div class="v3-forgot-back">
                            <a href="{{ url('/') }}">&larr; Back to Home</a>
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#login-form">Back to Login</a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
@section('scripts')
<script>
    (function () {
        var form = document.getElementById('forgot-form');
        var btn = document.getElementById('forgot-submit-btn');
        if (!form || !btn) return;

        var isSubmitting = false;
        var defaultHtml = btn.innerHTML;

        form.addEventListener('submit', function (e) {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }
            isSubmitting = true;
            btn.disabled = true;
            btn.classList.add('is-loading');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true" style="margin-right: 8px;"></i>Sending...';
        });

        window.addEventListener('pageshow', function (e) {
            if (e.persisted) {
                isSubmitting = false;
                btn.disabled = false;
                btn.classList.remove('is-loading');
                btn.innerHTML = defaultHtml;
            }
        });
    })();
</script>
@endsection
