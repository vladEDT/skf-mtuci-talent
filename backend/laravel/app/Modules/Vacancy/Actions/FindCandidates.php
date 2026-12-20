<?php

namespace App\Modules\Vacancy\Actions;

use App\Modules\Student\Models\Student;
use App\Modules\Vacancy\Models\Vacancy;
use App\Modules\Vacancy\Support\SkillMatch;
use Illuminate\Pagination\LengthAwarePaginator;

final class FindCandidates
{
    public function handle(Vacancy $job, int $page): LengthAwarePaginator
    {
        $needs = $job->required_skills ?? [];
        if (! $needs) {
            return new LengthAwarePaginator([], 0, 12, $page);
        }
        $base = Student::approved()->where(fn ($q) => $q->whereNull('job_status')->orWhere('job_status', '!=', 'closed'));
        $matches = (clone $base)->orderBy('id')->get(['id', 'skills', 'tools'])
            ->mapWithKeys(fn ($student) => [$student->id => SkillMatch::compare($needs, $student)])
            ->filter(fn ($match) => ! empty($match['percent']))->sortByDesc('percent');
        $slice = $matches->forPage($page, 12);
        $students = $base->whereKey($slice->keys()->all())->get(['id', 'name', 'study_group', 'course', 'program', 'avatar', 'job_status'])->keyBy('id');
        $rows = $slice->map(function ($match, $id) use ($students) {
            $student = $students->get($id);
            if ($student) {
                $student->match = $match;
            }

            return $student;
        })->filter()->values();

        return new LengthAwarePaginator($rows, $matches->count(), 12, $page);
    }
}
