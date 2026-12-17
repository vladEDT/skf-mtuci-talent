<?php

namespace App\Modules\Shortlist\Policies;

use App\Modules\Auth\Models\User;
use App\Modules\Shortlist\Models\Shortlist;

final class ShortlistPolicy
{
    public function manage(User $user, Shortlist $shortlist): bool
    {
        return $user->isStaff() && $user->id === $shortlist->user_id;
    }
}
