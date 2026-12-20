<?php

namespace App\Modules\Vacancy\Actions;

use App\Modules\Auth\Models\User;
use App\Modules\Vacancy\Models\Vacancy;
use App\Modules\Vacancy\Support\SkillMatch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Facades\DB;

final class SearchVacancies
{
    public function handle(array $filters, string $status, User $user): LengthAwarePaginator
    {
        $query = Vacancy::query();
        if ($user->managesVacancies()) {
            $query->withCount(['applications' => fn ($q) => $q->visible()]);
        } else {
            $query->forStudents()->withExists(['applications as applied' => fn ($q) => $q->where('user_id', $user->id)]);
        }
        if ($status === 'draft') {
            $query->whereNull('published_at')->latest('updated_at');
        } else {
            $query->whereNotNull('published_at')->latest('published_at');
        }
        foreach (['format', 'kind'] as $field) {
            if (isset($filters[$field])) {
                $query->whereIn($field, (array) $filters[$field]);
            }
        }
        if (filled($filters['q'] ?? null)) {
            $term = '%'.strtr(mb_strtolower($filters['q']), ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $skills = DB::getDriverName() === 'pgsql' ? 'json_array_elements_text(required_skills) as requirements(value)' : 'json_each(required_skills)';
            $query->where(function ($q) use ($term, $skills) {
                foreach (['title', 'company', 'city', 'description'] as $field) {
                    $q->orWhereRaw("lower($field) like ? escape '!'", [$term]);
                }
                $q->orWhereRaw("exists(select 1 from $skills where lower(value) like ? escape '!')", [$term]);
            });
        }

        $query->latest('id');
        $student = $user->isStaff() ? null : $user->profile()->withoutTrashed()->first();
        if (! empty($filters['recommended'])) {
            $page = (int) ($filters['page'] ?? 1);
            if (! $student) {
                return new Paginator([], 0, 9, $page);
            }
            $matches = (clone $query)->select(['id', 'required_skills'])->whereNotNull('required_skills')->get()
                ->mapWithKeys(fn ($job) => [$job->id => SkillMatch::compare($job->required_skills, $student)])->filter(fn ($match) => ! empty($match['percent']))->sortByDesc('percent');
            $slice = $matches->forPage($page, 9);
            $jobs = $query->whereKey($slice->keys()->all())->get()->keyBy('id');
            $ranked = $slice->map(function ($match, $id) use ($jobs) {
                $job = $jobs->get($id);
                if ($job) {
                    $job->match = $match;
                }

                return $job;
            })->filter()->values();

            return new Paginator($ranked, $matches->count(), 9, $page);
        }
        $results = $query->paginate(9);
        if ($student) {
            foreach ($results as $job) {
                $job->match = SkillMatch::compare($job->required_skills ?? [], $student);
            }
        }

        return $results;
    }
}
