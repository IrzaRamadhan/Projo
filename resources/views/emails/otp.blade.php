<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi Anda</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #fafafa;">
    
    <!-- Wrapper table for email client compatibility -->
    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="background-color: #fafafa;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                
                <!-- Main container -->
                <table width="500" border="0" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border: 1px solid #dbdbdb; max-width: 500px;">
                    
                    <!-- Logo Header -->
                    <tr>
                        <td align="center" style="padding: 32px 40px 20px 40px;">
                            <div style="font-size: 28px; font-weight: 600; color: #262626; letter-spacing: -0.5px;">
                                <img
                                    src="{{ asset('assets/images/logo.png') }}"
                                    alt="Arise Digital Logo"
                                    style="height: 100px;">
                            </div>
                        </td>
                    </tr>

                    <!-- Main content -->
                    <tr>
                        <td style="padding: 0 40px 40px 40px;">
                            
                            <!-- Greeting -->
                            <p style="margin: 0 0 20px 0; font-size: 16px; color: #262626; line-height: 1.5;">
                                Hai <strong>{{ $user->name }}</strong>,
                            </p>

                            <!-- Message -->
                            <p style="margin: 0 0 24px 0; font-size: 14px; color: #262626; line-height: 1.5;">
                                Kami mendapatkan permintaan untuk mereset kata sandi akun Anda.
                            </p>

                            <!-- Button/Code Box -->
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" style="margin: 0 0 24px 0;">
                                <tr>
                                    <td align="center" style="background-color: #0095f6; padding: 16px; border-radius: 4px;">
                                        <a href="#" style="display: block; text-decoration: none; color: #ffffff; font-size: 32px; font-weight: 600; letter-spacing: 4px; font-family: 'Courier New', monospace;">
                                            {{ $otp }}
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Disclaimer -->
                            <p style="margin: 0 0 16px 0; font-size: 14px; color: #262626; line-height: 1.5;">
                                Jika Anda mengabaikan pesan ini, maka kata sandi Anda tidak akan diubah. Jika Anda tidak meminta untuk mengatur ulang kata sandi, <a href="#" style="color: #00376b; text-decoration: none;">beri tahu kami</a>.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="padding: 24px 40px; border-top: 1px solid #dbdbdb; background-color: #fafafa;">
                            <p style="margin: 0 0 8px 0; font-size: 12px; color: #8e8e8e; line-height: 1.5;">
                                from Meta
                            </p>
                            <p style="margin: 0; font-size: 11px; color: #8e8e8e; line-height: 1.5;">
                                © Arise Digital. Pesan ini dikirimkan ke <a href="mailto:{{ $user->email }}" style="color: #00376b; text-decoration: none;">{{ $user->email }}</a> dan ditujukan untuk {{ $user->name }}.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

    <!-- Mobile responsiveness -->
    <style>
        @media only screen and (max-width: 600px) {
            table[width="500"] {
                width: 100% !important;
            }
            td[style*="padding: 32px 40px"] {
                padding: 24px 20px !important;
            }
            td[style*="padding: 0 40px 40px 40px"] {
                padding: 0 20px 32px 20px !important;
            }
            td[style*="padding: 24px 40px"] {
                padding: 20px 20px !important;
            }
        }
    </style>

</body>
</html>
