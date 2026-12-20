<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Enums\CodePurpose;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

final class LoginCode
{
    private function limit(string $key, int $max, int $ttl): void
    {
        abort_unless(RateLimiter::attempt($key, $max, fn () => true, $ttl), 429);
    }

    public function send(string $email, CodePurpose $purpose = CodePurpose::Login, string $scope = ''): void
    {
        $key = $purpose->key($email).$scope;
        $this->limit($key.':send', 1, 60);
        $this->limit($key.':hour', 10, 3600);
        $code = (string) random_int(100000, 999999);
        Cache::lock($key.':lock', 10)->block(3, function () use ($key, $code) {
            Cache::put($key, Hash::make($code), 300);
            RateLimiter::clear($key.':fails');
        });
        Mail::send(['html' => 'mail.code', 'text' => 'mail.code-text'], [
            'code' => $code,
            'title' => $purpose->title(),
        ], fn (Message $message) => $message->to($email)->subject($purpose->subject()));
    }

    public function consume(string $email, string $code, CodePurpose $purpose = CodePurpose::Login, string $scope = ''): void
    {
        $key = $purpose->key($email).$scope;
        Cache::lock($key.':lock', 10)->block(3, function () use ($key, $code) {
            $hash = Cache::get($key);
            abort_if(! $hash || RateLimiter::tooManyAttempts($key.':fails', 5), 422);
            $this->limit($key.':verify-hour', 10, 3600);
            $this->limit($key.':verify-day', 30, 86400);
            if (! Hash::check($code, $hash)) {
                RateLimiter::hit($key.':fails', 300);
                abort(422);
            }
            Cache::forget($key);
        });
    }
}
