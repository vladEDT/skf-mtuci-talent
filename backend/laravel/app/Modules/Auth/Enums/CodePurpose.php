<?php

namespace App\Modules\Auth\Enums;

enum CodePurpose: string
{
    case Login = 'login';
    case Password = 'password';

    public function key(string $email): string
    {
        return 'otp:'.$this->value.':'.hash('sha256', $email);
    }

    public function subject(): string
    {
        return match ($this) {
            self::Login => 'Талант СКФ МТУСИ — код входа',
            self::Password => 'Талант СКФ МТУСИ — код для установки пароля',
        };
    }
}
