<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title }} · Талант СКФ МТУСИ</title>
    <style>
        @media only screen and (max-width: 480px) {
            .content { padding: 26px 20px !important; }
            .headline { font-size: 24px !important; line-height: 31px !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#f5f5fb;color:#221c3f;font-family:Montserrat,Arial,sans-serif">
<div style="display:none;max-height:0;overflow:hidden;opacity:0">@yield('preview')</div>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#f5f5fb">
<tr><td align="center" style="padding:32px 12px">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:560px;background:#ffffff;border:1px solid #e4e1f1;border-radius:20px">
        <tr><td class="content" bgcolor="#39257e" style="background-image:linear-gradient(112deg,#30206e,#5139ab);border-radius:19px 19px 0 0;padding:24px 36px">
            <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                <tr>
                    <td width="56"><img src="{{ $message->embed(resource_path('mail/talent.png')) }}" width="44" height="44" alt="" style="display:block;border-radius:10px;border:1px solid #937dcc"></td>
                    <td style="color:#ffffff;font:700 22px/25px Montserrat,Arial,sans-serif">Талант<br><span style="font-size:11px;line-height:16px;letter-spacing:1.6px;color:#e5ddff">СКФ МТУСИ</span></td>
                </tr>
            </table>
        </td></tr>
        <tr><td class="content" style="padding:34px 36px;font:400 16px/25px Montserrat,Arial,sans-serif;color:#221c3f">
            <h1 class="headline" style="margin:0 0 14px;font-size:28px;line-height:35px;font-weight:700">{{ $title }}</h1>
            @yield('content')
        </td></tr>
        <tr><td style="padding:18px 22px;border-top:1px solid #e4e1f1;color:#69637e;font:400 13px/20px Montserrat,Arial,sans-serif;text-align:center">
            Талант СКФ МТУСИ · Автоматическое уведомление
        </td></tr>
    </table>
</td></tr>
</table>
</body>
</html>
