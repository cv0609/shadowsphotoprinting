<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Blog Submitted - Shadows Affordable Memories</title>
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
                            <h1 style="margin: 0; font-family: Georgia, 'Times New Roman', serif; font-size: 26px; font-weight: 400; color: #FFFFFF; letter-spacing: 0.01em; line-height: 1.25;">
                                New Blog Submitted for Review
                            </h1>
                            <p style="margin: 7px 0 0; font-size: 13.5px; color: #DCE7E0; letter-spacing: 0.02em; line-height: 1.4;">
                                Shadows Pro Circle &middot; Admin Notification
                            </p>
                        </td>
                    </tr>

                    <!-- 3. Email Content -->
                    <tr>
                        <td class="email-body-cell" style="padding: 32px 34px 26px; background-color: #FFFFFF;">
                            <p style="margin: 0 0 12px; font-size: 16.5px; font-weight: 600; color: #292725; line-height: 1.45;">
                                Hi Admin,
                            </p>

                            <p style="margin: 0 0 22px; font-size: 15px; color: #303632; line-height: 1.65;">
                                A new blog has been submitted and is awaiting your review.
                            </p>

                            <!-- Blog Details Card -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FAF7F0; border: 1px solid #E4DEC9; border-radius: 10px; margin: 0 0 18px;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <p style="margin: 0 0 10px; font-family: Georgia, 'Times New Roman', serif; font-size: 16px; color: #354D40;">
                                            Blog Details
                                        </p>
                                        <p style="margin: 0 0 6px; font-size: 14px; color: #303632; line-height: 1.55;">
                                            <strong style="color: #354D40;">Title:</strong> {{ $blog->title }}
                                        </p>
                                        <p style="margin: 0 0 6px; font-size: 14px; color: #303632; line-height: 1.55;">
                                            <strong style="color: #354D40;">Author:</strong> {{ $blog->user->first_name ?? $blog->user->username }}
                                        </p>
                                        <p style="margin: 0; font-size: 14px; color: #303632; line-height: 1.55;">
                                            <strong style="color: #354D40;">Submitted on:</strong> {{ $blog->created_at->format('F j, Y h:i A') }}
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Excerpt Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #E3EAE4; border: 1px solid #C8D2CB; border-left: 4px solid #506B5B; border-radius: 10px; margin: 0 0 24px;">
                                <tr>
                                    <td style="padding: 14px 18px;">
                                        <p style="margin: 0 0 6px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #253B2F;">
                                            Excerpt
                                        </p>
                                        <p style="margin: 0; font-size: 14px; color: #253B2F; line-height: 1.6;">
                                            {{ Str::limit(strip_tags($blog->description), 200) }}
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/admin/blogs/'.$blog->slug) }}" target="_blank" style="display: inline-block; background-color: #354D40; background-image: linear-gradient(135deg, #506B5B 0%, #354D40 100%); color: #FFFFFF; font-size: 15px; font-weight: 600; text-decoration: none; padding: 14px 30px; border-radius: 10px; border: 1px solid #2C4136;">
                                            Review &amp; Approve Blog
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- 4. Clean, Minimal Footer -->
                    <tr>
                        <td align="center" class="email-footer-cell" style="background-color: #FAF7F0; border-top: 1px solid #E4DEC9; padding: 24px 30px;">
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
