<?php

namespace App\Modules\Student\Policies;

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;

final class StudentPolicy
{
    public function dashboard(User $user): bool
    {
        return ! $user->isStaff();
    }

    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Student $student): bool
    {
        return $user->isStaff() ? $student->moderation_status === 'approved' : $user->id === $student->user_id;
    }

    public function moderate(User $user): bool
    {
        return $user->canModerate();
    }

    public function review(User $user, Student $student): bool
    {
        return $user->canModerate() && $student->moderation_status !== 'approved';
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
