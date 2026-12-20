<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Enums\CodePurpose;
use App\Modules\Auth\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ChangeEmail
{
    public function __construct(private LoginCode $codes, private PasswordLogin $login) {}

    public function handle(User $actor, string $email, #[\SensitiveParameter] string $password, ?string $code = null): void
    {
        $user = $this->login->handle($actor->email, $password);
        abort_unless($user->is($actor), 403);
        if (User::where('email', $email)->exists()) {
            throw ValidationException::withMessages(['email' => 'Этот адрес уже используется.']);
        }

        $scope = ':'.$user->id.':'.hash('sha256', $user->email.$user->password);
        if ($code === null) {
            $this->codes->send($email, CodePurpose::EmailChange, $scope);

            return;
        }

        $this->codes->consume($email, $code, CodePurpose::EmailChange, $scope);
        try {
            DB::transaction(function () use ($user, $email) {
                $current = User::lockForUpdate()->findOrFail($user->id);
                abort_unless($current->email === $user->email && $current->password === $user->password, 409);
                foreach ([$current->email, $email] as $address) {
                    Cache::forget(CodePurpose::Login->key($address));
                    Cache::forget(CodePurpose::Password->key($address));
                }
                $current->changeVerifiedEmail($email);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Этот адрес уже используется.']);
        }
    }
}
