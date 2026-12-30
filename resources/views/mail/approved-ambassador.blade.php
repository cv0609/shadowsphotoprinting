<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambassador Approval - Shadows Affordable Memories</title>
    <style>
        @media only screen and (max-width: 620px) {
            .email-outer {
                padding: 16px 10px !important;
            }

            .email-body-cell {
                padding: 24px 20px 20px !important;
            }

            .email-banner-cell {
                padding: 22px 20px !important;
            }

            .email-footer-cell {
                padding: 20px 18px !important;
            }
        }
    </style>
</head>

<body style="margin: 0; padding: 0; background-color: #FAF7F0; font-family: 'DM Sans', 'Segoe UI', Arial, sans-serif; color: #303632; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" class="email-outer" style="background-color: #FAF7F0; padding: 30px 14px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border: 1px solid #E4DEC9; border-radius: 16px; overflow: hidden; box-shadow: 0 14px 36px rgba(48, 54, 50, 0.08);">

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
                                Ambassador Approval
                            </h1>
                            <p style="margin: 7px 0 0; font-size: 13.5px; color: #DCE7E0; letter-spacing: 0.02em; line-height: 1.4;">
                                Shadows Pro Circle &middot; Welcome to the Team
                            </p>
                        </td>
                    </tr>

                    <!-- 3. Email Content -->
                    <tr>
                        <td class="email-body-cell" style="padding: 32px 34px 26px; background-color: #FFFFFF;">
                            <p style="margin: 0 0 12px; font-size: 17px; font-weight: 600; color: #292725; line-height: 1.45;">
                                Welcome Aboard, {{ $ambassador->name }}!
                            </p>

                            <p style="margin: 0 0 22px; font-size: 15px; color: #303632; line-height: 1.65;">
                                We're excited to let you know that your request to become a Shadows Ambassador has been approved.
                            </p>

                            <!-- Ambassador Profile Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FAF7F0; border: 1px solid #E4DEC9; border-radius: 10px; margin: 0 0 18px;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <p style="margin: 0 0 10px; font-family: Georgia, 'Times New Roman', serif; font-size: 16px; color: #354D40;">
                                            Your Ambassador Profile
                                        </p>
                                        <p style="margin: 0 0 6px; font-size: 14px; color: #303632; line-height: 1.55;">
                                            <strong style="color: #354D40;">Name:</strong> {{ $ambassador->name }}
                                        </p>
                                        <p style="margin: 0 0 6px; font-size: 14px; color: #303632; line-height: 1.55;">
                                            <strong style="color: #354D40;">Email:</strong> {{ $ambassador->email }}
                                        </p>
                                        <p style="margin: 0; font-size: 14px; color: #303632; line-height: 1.55;">
                                            <strong style="color: #354D40;">Status:</strong>
                                            <span style="display: inline-block; background-color: #E3EAE4; color: #253B2F; font-size: 12.5px; font-weight: 700; padding: 2px 10px; border-radius: 999px;">Approved</span>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Login Details Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #E3EAE4; border: 1px solid #C8D2CB; border-left: 4px solid #506B5B; border-radius: 10px; margin: 0 0 22px;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <p style="margin: 0 0 10px; font-family: Georgia, 'Times New Roman', serif; font-size: 16px; color: #253B2F;">
                                            Your Login Details
                                        </p>
                                        <p style="margin: 0 0 6px; font-size: 14px; color: #253B2F; line-height: 1.55;">
                                            <strong>Login URL:</strong>
                                            <a href="{{ url('/') }}" target="_blank" style="color: #354D40; text-decoration: underline;">{{ url('/') }}</a>
                                        </p>
                                        <p style="margin: 0{{ $password ? ' 0 6px' : '' }}; font-size: 14px; color: #253B2F; line-height: 1.55;">
                                            <strong>Email:</strong> {{ $ambassador->email }}
                                        </p>
                                        @if($password)
                                            <p style="margin: 0; font-size: 14px; color: #253B2F; line-height: 1.55;">
                                                <strong>Password:</strong>
                                                <span style="background-color: #FFFFFF; border: 1px solid #C8D2CB; padding: 2px 8px; border-radius: 5px; font-family: monospace; font-weight: 700;">{{ $password }}</span>
                                            </p>
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0 0 18px; font-size: 14.5px; color: #303632; line-height: 1.6;">
                                Once logged in, you can access your Ambassador Profile directly using the button below:
                            </p>

                            <!-- CTA Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 0 0 14px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/my-account/ambassador/') }}" target="_blank" style="display: inline-block; background-color: #354D40; background-image: linear-gradient(135deg, #506B5B 0%, #354D40 100%); color: #FFFFFF; font-size: 15px; font-weight: 600; text-decoration: none; padding: 14px 32px; border-radius: 10px; border: 1px solid #2C4136;">
                                            View Ambassador Profile
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0 0 20px; text-align: center; font-size: 12.5px; color: #6B726E;">
                                (Note: you must be logged in to view this page)
                            </p>

                            <p style="margin: 0; font-size: 14.5px; color: #4F5852; line-height: 1.6;">
                                We're excited to have you on the team. Let's make great things happen together!
                            </p>
                        </td>
                    </tr>

                    <!-- 4. Clean, Minimal Footer -->
                    <tr>
                        <td align="center" class="email-footer-cell" style="background-color: #FAF7F0; border-top: 1px solid #E4DEC9; padding: 24px 30px;">
                            <p style="margin: 0 0 4px; font-size: 13.5px; font-weight: 600; color: #292725; line-height: 1.45;">
                                Need help?
                            </p>
                            <p style="margin: 0 0 14px; font-size: 12.5px; color: #4F5852; line-height: 1.55;">
                                If you need assistance with your ambassador account, simply reply to this email or visit our website.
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
