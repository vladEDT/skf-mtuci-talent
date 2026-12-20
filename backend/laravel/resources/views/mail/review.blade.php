@extends('mail.layout')
@section('preview', 'Проверьте профиль студента и приложенные документы.')
@section('content')
    <p style="margin:0 0 16px">Анкета <strong>№{{ $id }}</strong> ждёт проверки. Посмотрите данные студента и приложенные документы.</p>
    <p style="margin:0;color:#69637e;font-size:15px;line-height:23px">Подтвердите профиль или укажите, что нужно исправить. Студент получит решение по почте.</p>
    @include('mail.button', ['label'=>'Перейти к проверке'])
@endsection
