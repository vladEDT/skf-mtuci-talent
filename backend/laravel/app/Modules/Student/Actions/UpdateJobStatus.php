<?php

namespace App\Modules\Student\Actions;

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;

final class UpdateJobStatus
{
    public function handle(User $owner, string $status): void
    {
        $profile = Student::where('user_id', $owner->id)->firstOrFail();
        $profile->job_status = $status;
        $profile->saveOrFail();
    }
}
