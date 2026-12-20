<?php

namespace App\Modules\Student\Actions;

use App\Modules\Student\Models\Student;
use Illuminate\Support\Facades\DB;

final class ReviewStudent
{
    public function handle(Student $student, array $decision): void
    {
        DB::transaction(function () use ($student, $decision) {
            $current = Student::lockForUpdate()->findOrFail($student->id);
            abort_if($current->revision !== (int) $decision['revision'] || $current->moderation_status === 'approved', 409, 'Анкета изменилась. Откройте её заново.');
            $current->moderation_status = $decision['status'];
            $current->moderation_reason = $decision['reason'] ?? null;
            $current->saveOrFail();
        });
    }
}
