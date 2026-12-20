<?php

namespace App\Modules\Vacancy\Models;

use App\Modules\Student\Models\Student;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'student_id', 'message', 'job_title', 'company'])]
final class VacancyApplication extends Model
{
    public const STATUSES = ['submitted' => 'Отправлен', 'reviewing' => 'На рассмотрении', 'invited' => 'Приглашение', 'accepted' => 'Принят', 'rejected' => 'Отказ'];

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function scopeVisible(Builder $query): void
    {
        $query->whereHas('student', fn ($s) => $s->approved()->whereColumn('students.user_id', 'vacancy_applications.user_id'));
    }
}
