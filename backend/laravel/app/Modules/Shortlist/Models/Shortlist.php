<?php

namespace App\Modules\Shortlist\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['company', 'title'])]
final class Shortlist extends Model
{
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function students(): BelongsToMany
    {
        return (new ShortlistStudents(Student::query(), $this, 'shortlist_student', 'shortlist_id', 'student_id', 'id', 'id', 'students'))->where('students.moderation_status', 'approved')->orderBy('students.name');
    }
}
