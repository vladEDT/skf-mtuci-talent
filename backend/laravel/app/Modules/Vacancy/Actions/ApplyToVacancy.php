<?php

namespace App\Modules\Vacancy\Actions;

use App\Modules\Auth\Models\User;
use App\Modules\Notification\Actions\Notify;
use App\Modules\Student\Models\ModerationSetting;
use App\Modules\Student\Models\Student;
use App\Modules\Vacancy\Models\Vacancy;
use Illuminate\Support\Facades\DB;

final class ApplyToVacancy
{
    public function __construct(private Notify $notify) {}

    public function handle(int $id, User $user, ?string $message): void
    {
        DB::transaction(function () use ($id, $user, $message) {
            abort_unless(ModerationSetting::showVacancies(), 403);
            $job = Vacancy::forStudents()->lockForUpdate()->findOrFail($id);
            $profile = Student::approved()->where('user_id', $user->id)->lockForUpdate()->first();
            abort_unless($profile, 403);
            $application = $job->applications()->firstOrCreate(['user_id' => $user->id], ['student_id' => $profile->id, 'message' => $message, 'job_title' => $job->title, 'company' => $job->company]);
            abort_unless($application->wasRecentlyCreated, 409);
            foreach (User::where('role', 'staff')->where('can_manage_vacancies', true)->pluck('id') as $recipient) {
                $this->notify->handle($recipient, 'application', 'Новый отклик на вакансию', "«{$job->title}» · {$job->company}", "/vacancies/{$job->id}/applications");
            }
        });
    }
}
