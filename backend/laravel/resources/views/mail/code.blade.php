@extends('mail.layout')
@section('preview', 'Одноразовый код действует 5 минут. Не сообщайте его другим людям.')
@section('content')
    <p style="margin:0 0 22px">Введите этот код на сайте «Талант СКФ МТУСИ». Он действует <strong>5 минут</strong>.</p>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr><td align="center" bgcolor="#efeafd" style="padding:22px 0 22px 6px;border-radius:14px;color:#39257e;font:700 34px/44px Montserrat,Arial,sans-serif;letter-spacing:6px;white-space:nowrap">{{ $code }}</td></tr>
    </table>
    <p style="margin:22px 0 0;font-size:14px;line-height:22px;color:#69637e">Не сообщайте код никому, даже сотрудникам университета. Если вы не запрашивали код, просто проигнорируйте письмо.</p>
@endsection
