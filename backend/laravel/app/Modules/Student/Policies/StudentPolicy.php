<?php

namespace App\Modules\Student\Policies;

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;

final class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Student $student): bool
    {
        return $user->isStaff() || $user->id === $student->user_id;
    }

    public function create(User $user): bool
    {
        return ! $user->isStaff() && ! $user->profile()->exists();
    }

    public function update(User $user, Student $student): bool
    {
        return ! $user->isStaff() && $user->id === $student->user_id;
    }
}
