@extends('front-end.layout.main')
@section('styles')
<style>
    html,
    body,
    .main-page {
        background-color: #FAF7F0 !important;
        color: #303632 !important;
    }

    .v3-verify-section {
        background-color: #FAF7F0 !important;
        padding: clamp(24px, 3vw, 40px) 0 clamp(48px, 5vw, 72px) !important;
        font-family: 'Figtree', 'DM Sans', sans-serif;
    }

    .v3-verify-section > .container {
        max-width: 1600px !important;
        margin: 0 auto !important;
        padding: 0 clamp(16px, 4vw, 48px) !important;
    }

    .v3-verify-card {
        max-width: 520px;
        margin: 0 auto;
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 18px 44px rgba(48, 54, 50, 0.08);
    }

    .v3-verify-header {
        background: linear-gradient(135deg, #506B5B 0%, #354D40 100%);
        border-bottom: 2px solid #C8D2CB;
        padding: 20px 28px;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .v3-verify-header-icon {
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

    .v3-verify-header h2 {
        margin: 0;
        font-family: 'Marcellus', Georgia, serif;
        font-size: 24px;
        font-weight: 400;
        color: #FFFFFF;
        line-height: 1.2;
    }

    .v3-verify-body {
        padding: 28px 28px 30px;
        background: #FFFFFF;
        text-align: center;
    }

    .v3-verify-badge-icon {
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
        margin-bottom: 16px;
    }

    .v3-verify-badge-icon.is-error {
        background: #FDF2F2;
        border-color: #F5C2C7;
        color: #9B2C2C;
    }

    .v3-verify-body h3 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 24px;
        font-weight: 400;
        color: #292725;
        margin: 0 0 10px;
    }

    .v3-verify-desc {
        color: #4F5852;
        font-size: 15px;
        line-height: 1.6;
        margin: 0 0 22px;
    }

    .v3-verify-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background-color: #506B5B !important;
        color: #FFFFFF !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 12px 24px !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }

    .v3-verify-btn:hover {
        background-color: #354D40 !important;
        color: #FFFFFF !important;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(53, 77, 64, 0.2);
    }

    .v3-verify-btn:disabled,
    .v3-verify-btn.is-loading {
        opacity: 0.8 !important;
        cursor: not-allowed !important;
        transform: none !important;
        box-shadow: none !important;
    }

    .v3-verify-back {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #EDE7D7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .v3-verify-back a {
        color: #506B5B;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .v3-verify-back a:hover {
        color: #354D40;
        text-decoration: underline;
    }

    @media (max-width: 575px) {
        .v3-verify-header {
            padding: 16px 18px;
            gap: 11px;
        }
        .v3-verify-header-icon {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            font-size: 14px;
        }
        .v3-verify-header h2 {
            font-size: 21px;
        }
        .v3-verify-body {
            padding: 22px 18px 24px;
        }
    }
</style>
@endsection
@section('content')
<section class="v3-verify-section lost-your-password">
    <h1 class="seo-visually-hidden">Email Verification</h1>
    <div class="container">
        <div class="v3-verify-card">
            <div class="v3-verify-header">
                <span class="v3-verify-header-icon" aria-hidden="true">
                    <i class="fas fa-envelope-open-text"></i>
                </span>
                <h2>Email Verification</h2>
            </div>
            <div class="v3-verify-body">
                @if(Session::has('success'))
                    <div class="v3-verify-badge-icon" aria-hidden="true">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Email Verified!</h3>
                    <p class="v3-verify-desc">{{ Session::get('success') }}</p>
                    <a href="javascript:void(0);" class="v3-verify-btn" data-bs-toggle="modal" data-bs-target="#login-form">Go to Login</a>
                    <div class="v3-verify-back">
                        <a href="{{ url('/') }}">&larr; Back to Home</a>
                    </div>
                @elseif(isset($user) && !empty($user))
                    @if($user->is_email_verified == '0')
                        <div class="v3-verify-badge-icon" aria-hidden="true">
                            <i class="far fa-envelope"></i>
                        </div>
                        <h3>Verify Your Email Address</h3>
                        <p class="v3-verify-desc">
                            Please verify your email address.<br>
                            Once verified, you can log in to your account.
                        </p>
                        <form action="{{ route('email-verification') }}" method="POST" id="email-verify-form">
                            @csrf
                            <input type="hidden" name="email" value="{{ $user->email }}">
                            <button type="submit" id="verify-submit-btn" class="v3-verify-btn reset_password">
                                Verify Email
                            </button>
                        </form>
                        <div class="v3-verify-back">
                            <a href="{{ url('/') }}">&larr; Back to Home</a>
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#login-form">Back to Login</a>
                        </div>
                    @else
                        <div class="v3-verify-badge-icon" aria-hidden="true">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3>Already Verified</h3>
                        <p class="v3-verify-desc">Your email address is already verified. You can log in to your account.</p>
                        <a href="javascript:void(0);" class="v3-verify-btn" data-bs-toggle="modal" data-bs-target="#login-form">Go to Login</a>
                        <div class="v3-verify-back">
                            <a href="{{ url('/') }}">&larr; Back to Home</a>
                        </div>
                    @endif
                @else
                    <div class="v3-verify-badge-icon is-error" aria-hidden="true">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h3>Something Went Wrong</h3>
                    <p class="v3-verify-desc">We could not verify this link. Please check your verification email or contact support.</p>
                    <a href="{{ url('/') }}" class="v3-verify-btn">Back to Home</a>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
@section('scripts')
<script>
    (function () {
        var form = document.getElementById('email-verify-form');
        var btn = document.getElementById('verify-submit-btn');
        if (!form || !btn) return;

        var isSubmitting = false;
        form.addEventListener('submit', function (e) {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }
            isSubmitting = true;
            btn.disabled = true;
            btn.classList.add('is-loading');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true" style="margin-right: 6px;"></i>Verifying...';
        });
    })();
</script>
@endsection
