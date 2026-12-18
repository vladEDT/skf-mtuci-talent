<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Enums\CodePurpose;
use App\Modules\Auth\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

final class SetPassword
{
    public function __construct(private LoginCode $codes) {}

    public function handle(string $email, string $code, #[\SensitiveParameter] string $password): void
    {
        $this->codes->consume($email, $code, CodePurpose::Password);
        $hash = Hash::make($password);
        DB::transaction(function () use ($email, $hash) {
            $user = User::firstOrCreate(['email' => $email]);
            $user = User::whereKey($user->id)->where('email', $email)->lockForUpdate()->firstOrFail();
            $user->password = $hash;
            $user->saveOrFail();
            $user->tokens()->delete();
            Cache::forget(CodePurpose::Login->key($email));
        });
    }
}
