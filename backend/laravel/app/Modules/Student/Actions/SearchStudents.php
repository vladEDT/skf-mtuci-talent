<?php

namespace App\Modules\Student\Actions;

use App\Modules\Student\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class SearchStudents
{
    public function handle(array $filters): Collection
    {
        $query = Student::approved()->with('owner');
        foreach (['job_status', 'study_group', 'course', 'program'] as $field) {
            if (isset($filters[$field])) {
                $query->whereIn($field, (array) $filters[$field]);
            }
        }
        if (isset($filters['ids'])) {
            $query->whereIn('id', $filters['ids']);
        }
        if (! empty($filters['activity'])) {
            $query->where(function ($query) use ($filters) {
                foreach ((array) $filters['activity'] as $activity) {
                    $query->orWhere($activity, true);
                }
            });
        }
        $pg = DB::getDriverName() === 'pgsql';
        $values = fn ($key) => $pg ? "json_array_elements_text($key) as entries(value)" : "json_each($key)";
        foreach ($filters['tags'] ?? [] as $tag) {
            $query->where(function ($q) use ($values, $tag) {
                foreach (['skills', 'tools'] as $field) {
                    $q->orWhereRaw('exists(select 1 from '.$values($field).' where lower(value)=?)', [mb_strtolower($tag)]);
                }
            });
        }
        $fields = ['name', 'study_group', 'program', 'interests', 'portfolio_text', 'experience', 'achievements'];
        foreach (preg_split('/[\s,;]+/u', mb_strtolower($filters['q'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $term) {
            $like = '%'.strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $query->where(function ($q) use ($fields, $like, $values) {
                foreach ($fields as $field) {
                    $q->orWhereRaw("lower($field) like ? escape '!'", [$like]);
                }
                foreach (['skills', 'tools'] as $field) {
                    $q->orWhereRaw('exists(select 1 from '.$values($field)." where lower(value) like ? escape '!')", [$like]);
                }
            });
        }
        $rows = $query->orderBy('id')->get();
        if (! isset($filters['sort'])) {
            return $rows;
        }
        $desc = $filters['sort'] === 'experience_desc';

        return $rows->sortBy(fn ($s) => $s->experience_months ?? ($desc ? -1 : PHP_INT_MAX), SORT_REGULAR, $desc)->values();
    }

    public function facets(): array
    {
        $options = [];
        foreach (['course', 'study_group', 'program'] as $key) {
            $options[$key] = Student::approved()->distinct()->orderBy($key)->pluck($key);
        }
        $options['tags'] = Student::approved()->get(['skills', 'tools'])->flatMap(fn (Student $s) => array_merge($s->skills, $s->tools))->countBy()->sortDesc()->keys();

        return $options;
    }
}
