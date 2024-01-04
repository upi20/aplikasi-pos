</html>

<!DOCTYPE html>
<html lang="en" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <meta charset="utf-8">
    <meta name="x-apple-disable-message-reformatting">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="format-detection" content="telephone=no, date=no, address=no, email=no">
    <!--[if mso]> <xml><o:officedocumentsettings><o:pixelsperinch>96</o:pixelsperinch></o:officedocumentsettings></xml> <![endif]-->

    <link
        href="https://fonts.googleapis.com/css?family=Montserrat:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700"
        rel="stylesheet" media="screen">
    <style>
        .hover-underline:hover {
            text-decoration: underline !important;
        }

        @media (max-width: 600px) {
            .sm-w-full {
                width: 100% !important;
            }

            .sm-px-24 {
                padding-left: 24px !important;
                padding-right: 24px !important;
            }

            .sm-py-24 {
                padding-top: 24px !important;
                padding-bottom: 24px !important;
            }
        }
    </style>
</head>

<body style="margin: 0; width: 100%; padding: 0; word-break: break-word; -webkit-font-smoothing: antialiased;">
    <div style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly; display: none;">
        Verifikasi email.
    </div>
    <div role="article" aria-roledescription="email" aria-label="" lang="en"
        style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly;">
        <table style="width: 100%; font-family: Montserrat, -apple-system, 'Segoe UI', sans-serif;" cellpadding="0"
            cellspacing="0" role="presentation">
            <tr>
                <td align="center"
                    style="mso-line-height-rule: exactly; background-color: #eceff1; font-family: Montserrat, -apple-system, 'Segoe UI', sans-serif;">
                    <table class="sm-w-full" style="width: 600px;" cellpadding="0" cellspacing="0" role="presentation">
                        <tr>
                            <td class="sm-py-24 sm-px-24"
                                style="mso-line-height-rule: exactly; padding: 48px; text-align: center; font-family: Montserrat, -apple-system, 'Segoe UI', sans-serif;">
                                <a href="{{ url('') }}"
                                    style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly;">
                                    <img src="{{ url(setting_get(set_front('app.foto_dark_landscape_mode'))) }}"
                                        alt="{{ settings()->get(set_admin('app.title'), env('APP_NAME')) }}"
                                        style="max-height: 100px; vertical-align: middle; line-height: 100%; border: 0;">
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td align="center" class="sm-px-24"
                                style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly;">
                                <table style="width: 100%;" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td class="sm-px-24"
                                            style="mso-line-height-rule: exactly; border-radius: 4px; background-color: #ffffff; padding: 48px; text-align: left; font-family: Montserrat, -apple-system, 'Segoe UI', sans-serif; font-size: 16px; line-height: 24px; color: #626262;">
                                            <p
                                                style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly; margin-bottom: 0; font-size: 20px; font-weight: 600;">
                                                Hallo
                                            </p>
                                            <p
                                                style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly; margin-top: 0; font-size: 24px; font-weight: 700; color: #ff5850;">
                                                {{ $peserta->nama }}
                                            </p>
                                            <p
                                                style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly; margin: 0; margin-bottom: 24px;">
                                                {{ $deskripsi }}
                                            </p>

                                            <table align="center"
                                                style="margin-left: auto; margin-right: auto; width: 100%; text-align: center;"
                                                cellpadding="0" cellspacing="0" role="presentation">
                                                <tr>
                                                    <td align="center"
                                                        style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly;">
                                                        <table style="margin-top: 24px; margin-bottom: 24px;"
                                                            cellpadding="0" cellspacing="0" role="presentation">
                                                            <tr>
                                                                <td align="center"
                                                                    style="mso-line-height-rule: exactly; mso-padding-alt: 16px 24px; border-radius: 4px; background-color: #DB5530; font-family: Montserrat, -apple-system, 'Segoe UI', sans-serif;">
                                                                    <a href="{{ route('peserta.profile.verifikasi_email', $peserta->email_verifed_token) }}"
                                                                        style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly; display: block; padding-left: 24px; padding-right: 24px; padding-top: 16px; padding-bottom: 16px; font-size: 16px; font-weight: 600; line-height: 100%; color: #ffffff; text-decoration: none;">
                                                                        Verifikasi Email
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>

                                            <p
                                                style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly; margin-top: 6px; margin-bottom: 20px; font-size: 16px; line-height: 24px;">
                                                Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi kami
                                                melalui
                                                <a href="https://api.whatsapp.com/send?phone={{ settings()->get(set_front('app.no_whatsapp')) }}"
                                                    style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly;">
                                                    WhatsApp</a>.
                                                Kami siap memberikan bantuan sebisa mungkin.
                                            </p>

                                            <p
                                                style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly; margin-top: 6px; margin-bottom: 20px; font-size: 16px; line-height: 24px;">
                                                Hormat Kami,
                                                <br>{{ settings()->get(set_front('app.title'), env('APP_NAME')) }}
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td
                                style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly; height: 20px;">
                            </td>
                        </tr>
                        <tr>
                            <td
                                style="mso-line-height-rule: exactly; padding-left: 48px; padding-right: 48px; font-family: Montserrat, -apple-system, 'Segoe UI', sans-serif; font-size: 14px; color: #eceff1;">
                                <p
                                    style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly; color: #263238; text-align: center">
                                    {!! str_parse(setting_get(set_front('app.copyright')), [
                                        ['search' => '__version__', 'replace' => get_version()],
                                    ]) !!}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td
                                style="font-family: 'Montserrat', sans-serif; mso-line-height-rule: exactly; height: 16px;">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
