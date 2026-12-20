@extends('mail.layout')
@section('preview', $approved ? 'Ваша анкета появилась в каталоге студентов.' : 'Узнайте, что нужно исправить для повторной проверки.')
@section('content')
    @if($approved)
        <p style="margin:0">Ваша анкета появилась в каталоге. Теперь сотрудники университета могут найти вас по навыкам и добавить в подборку для компании.</p>
    @else
        <p style="margin:0 0 20px">Анкета пока скрыта из каталога. Исправьте данные и сохраните профиль, чтобы отправить его на повторную проверку.</p>
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="table-layout:fixed">
            <tr><td bgcolor="#fff3f6" style="padding:18px 20px;border-radius:12px;color:#221c3f;font:400 15px/23px Montserrat,Arial,sans-serif;overflow-wrap:anywhere;word-break:break-word">
                <strong style="color:#ac254e">Причина отклонения</strong><br>
                {!! nl2br(e($reason)) !!}
            </td></tr>
        </table>
    @endif
    @include('mail.button', ['label'=>'Открыть профиль'])
@endsection
