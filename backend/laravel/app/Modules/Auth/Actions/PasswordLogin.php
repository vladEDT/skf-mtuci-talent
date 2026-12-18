<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Timebox;

final class PasswordLogin
{
    public function handle(string $email, #[\SensitiveParameter] string $password): User
    {
        $key = 'password-login:'.hash('sha256', $email);
        abort_if(RateLimiter::tooManyAttempts($key, 5), 429);
        $user = (new Timebox)->call(function () use ($email, $password) {
            $user = User::where('email', $email)->lockForUpdate()->first();

            return $user?->password && strlen($password) <= 72 && ! str_contains($password, "\0") && Hash::check($password, $user->password) ? $user : null;
        }, 250000);
        if (! $user) {
            RateLimiter::hit($key, 60);
            abort(422);
        }
        RateLimiter::clear($key);

        return $user;
    }
}
