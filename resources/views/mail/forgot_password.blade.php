<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password - Shadows Photo Printing</title>
</head>

<body style="margin: 0; padding: 0; background-color: #FAF7F0; font-family: 'DM Sans', 'Segoe UI', Arial, sans-serif; color: #303632; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FAF7F0; padding: 28px 14px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border: 1px solid #E4DEC9; border-radius: 14px; overflow: hidden;">

                    <!-- Brand Logo Header -->
                    <tr>
                        <td align="center" style="background-color: #FFFFFF; padding: 22px 24px 18px; border-bottom: 1px solid #EFECE2;">
                            <a href="{{ env('SITE_DOMAIN') ?: 'https://shadowsphotoprinting.com.au/' }}" target="_blank" style="text-decoration: none;">
                                <img src="{{ rtrim(env('SITE_DOMAIN') ?: 'https://shadowsphotoprinting.com.au/', '/') }}/assets/images/logo-shadows-v3.png?v=4" alt="Shadows Affordable Memories" style="max-width: 180px; width: 100%; height: auto; display: block; border: 0;">
                            </a>
                        </td>
                    </tr>

                    <!-- Sage-Green Title Banner -->
                    <tr>
                        <td align="center" style="background-color: #506B5B; background-image: linear-gradient(135deg, #506B5B 0%, #354D40 100%); border-bottom: 2px solid #C8D2CB; padding: 24px 28px;">
                            <h1 style="margin: 0; font-family: Georgia, 'Times New Roman', serif; font-size: 26px; font-weight: 400; color: #FFFFFF; letter-spacing: 0.01em; line-height: 1.25;">
                                Reset Your Password
                            </h1>
                            <p style="margin: 6px 0 0; font-size: 13px; color: #DCE7E0; line-height: 1.4;">
                                Affordable Memories, Beautiful Prints
                            </p>
                        </td>
                    </tr>

                    <!-- Main Body -->
                    <tr>
                        <td style="padding: 30px 32px 24px; background-color: #FFFFFF;">
                            <p style="margin: 0 0 14px; font-size: 16px; font-weight: 600; color: #292725; line-height: 1.5;">
                                Hi {{ $data['username'] }},
                            </p>

                            <p style="margin: 0 0 22px; font-size: 15px; color: #303632; line-height: 1.65;">
                                You requested to reset your password for your Shadows Affordable Memories account. Click the button below to choose a new password:
                            </p>

                            <!-- Primary CTA Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 0 0 24px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $data['resetUrl'] }}" target="_blank" style="display: inline-block; background-color: #506B5B; color: #FFFFFF; font-size: 15px; font-weight: 600; text-decoration: none; padding: 13px 32px; border-radius: 8px; letter-spacing: 0.01em;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Expiry & Fallback Link Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FAF7F0; border: 1px solid #E4DEC9; border-radius: 10px; margin: 0 0 18px;">
                                <tr>
                                    <td style="padding: 14px 16px;">
                                        <p style="margin: 0 0 8px; font-size: 13.5px; font-weight: 600; color: #354D40; line-height: 1.45;">
                                            This password reset link will expire in 24 hours.
                                        </p>
                                        <p style="margin: 0; font-size: 12.5px; color: #4F5852; line-height: 1.5;">
                                            If the button above doesn't work, copy and paste this link into your browser:<br>
                                            <a href="{{ $data['resetUrl'] }}" target="_blank" style="color: #506B5B; word-break: break-all; text-decoration: underline;">{{ $data['resetUrl'] }}</a>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0; font-size: 13px; color: #6B726E; line-height: 1.55;">
                                If you didn't request a password reset, you can safely ignore this email — your password will remain unchanged.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: #FAF7F0; border-top: 1px solid #E4DEC9; padding: 18px 24px;">
                            <p style="margin: 0 0 6px; font-size: 13.5px; color: #4F5852; line-height: 1.5;">
                                Thanks for choosing
                                <a href="{{ env('SITE_DOMAIN') ?: 'https://shadowsphotoprinting.com.au/' }}" target="_blank" style="color: #506B5B; font-weight: 600; text-decoration: none;">shadowsphotoprinting.com.au</a>
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #7A827D;">
                                &copy; {{ date('Y') }} Shadows Photo Printing &middot; Affordable Memories
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
