<?php

namespace App\Modules\Student\Actions;

use App\Modules\Student\Models\Student;
use Illuminate\Support\Facades\DB;

final class RecordActivity
{
    public const TIMEZONE = 'Europe/Moscow';

    public static function handle(Student $student, int $actor, string $kind): void
    {
        if (! $student->user_id || $student->user_id === $actor || $student->moderation_status !== 'approved' || $student->trashed()) {
            return;
        }
        $now = now();
        DB::table('student_activities')->insertOrIgnore([
            'student_id' => $student->id, 'owner_id' => $student->user_id, 'actor_id' => $actor, 'kind' => $kind,
            'day' => $now->copy()->timezone(self::TIMEZONE)->toDateString(),
            'source_id' => $actor, 'created_at' => $now,
        ]);
    }
}
