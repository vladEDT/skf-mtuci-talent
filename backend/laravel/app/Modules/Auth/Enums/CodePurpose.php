<?php

namespace App\Modules\Auth\Enums;

enum CodePurpose: string
{
    case Login = 'login';
    case Password = 'password';
    case EmailChange = 'email-change';

    public function title(): string
    {
        return match ($this) {
            self::Login => 'Код для входа',
            self::Password => 'Код для установки пароля',
            self::EmailChange => 'Подтверждение новой почты',
        };
    }

    public function key(string $email): string
    {
        return 'otp:'.$this->value.':'.hash('sha256', $email);
    }

    public function subject(): string
    {
        return match ($this) {
            self::Login => 'Талант СКФ МТУСИ — код входа',
            self::Password => 'Талант СКФ МТУСИ — код для установки пароля',
            self::EmailChange => 'Талант СКФ МТУСИ — подтверждение новой почты',
        };
    }
}
