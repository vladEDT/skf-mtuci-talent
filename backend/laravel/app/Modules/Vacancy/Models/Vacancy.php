<?php

namespace App\Modules\Vacancy\Models;

use App\Modules\Vacancy\Support\SkillMatch;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'company', 'city', 'format', 'kind', 'salary', 'description', 'url', 'skill_names', 'visible_to_students'])]
final class Vacancy extends Model
{
    public function applications(): HasMany
    {
        return $this->hasMany(VacancyApplication::class);
    }

    protected $attributes = ['visible_to_students' => true];

    public function getSkillNamesAttribute(): string
    {
        return implode(', ', $this->required_skills ?? []);
    }

    public function setSkillNamesAttribute(?string $value): void
    {
        $this->required_skills = SkillMatch::parse($value);
    }

    protected $casts = ['required_skills' => 'array', 'published_at' => 'datetime', 'visible_to_students' => 'boolean'];

    public function scopeForStudents(Builder $query): void
    {
        $query->where('visible_to_students', true)->whereNotNull('published_at');
    }

    public function getPublishedAttribute(): bool
    {
        return $this->published_at !== null;
    }

    public function setPublishedAttribute(mixed $value): void
    {
        $this->published_at = filter_var($value, FILTER_VALIDATE_BOOLEAN) ? ($this->published_at ?? now()) : null;
    }
}
