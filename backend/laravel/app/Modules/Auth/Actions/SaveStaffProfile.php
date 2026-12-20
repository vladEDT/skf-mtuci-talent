<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Models\User;
use App\Support\Avatar;

final class SaveStaffProfile
{
    public function handle(User $user, array $data): void
    {
        foreach (['first_name', 'last_name', 'position', 'department'] as $key) {
            $user->$key = $data[$key] ?? null;
        }
        if (isset($data['avatar'])) {
            $user->avatar = Avatar::thumbnail($data['avatar']);
        } elseif ($data['remove_avatar'] ?? false) {
            $user->avatar = null;
        }
        $user->saveOrFail();
    }
}
