<?php

namespace App\Modules\Student\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Student\Support\Portfolio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

#[Fillable(['projects', 'jobs', 'events', 'name', 'study_group', 'course', 'program', 'skills', 'tools', 'interests', 'experience', 'achievements', 'experience_months', 'contest', 'hackathon', 'download_allowed'])]
final class Student extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        self::retrieved(function (self $s) {
            if ($s->jobs) {
                $s->experience_months = Portfolio::months($s->jobs);
            }
        });
        self::updated(function (self $student) {
            if ($student->wasChanged('events')) {
                $removed = array_diff(array_column($student->getOriginal('events') ?? [], 'diploma'), array_column($student->events ?? [], 'diploma'));
                foreach (array_filter($removed) as $uuid) {
                    $path = $student->diplomaPath($uuid);
                    DB::afterCommit(fn () => Storage::disk('local')->delete($path));
                }
            }
            $previous = $student->getRawOriginal('resume');
            if ($previous && $student->wasChanged('resume')) {
                DB::afterCommit(fn () => Storage::disk('local')->delete($previous));
            }
        });
        self::saving(function (self $s) {
            if ($s->jobs) {
                $s->experience_months = Portfolio::months($s->jobs);
            } elseif ($s->isDirty('jobs') && $s->getRawOriginal('jobs')) {
                $s->experience_months = null;
            }
            if ($s->events !== null) {
                foreach (['hackathon', 'contest'] as $type) {
                    $s->$type = in_array($type, array_column($s->events, 'type'), true);
                }
            }
            if ($s->isDirty(['projects', 'jobs', 'events'])) {
                $s->portfolio_text = Portfolio::summary(array_merge($s->projects ?? [], $s->jobs ?? [], $s->events ?? []));
            }
            if ($s->isDirty('user_id') && $s->exists) {
                $s->download_allowed = false;
            }
        });
    }

    public function diplomaPath(string $uuid): string
    {
        return "diplomas/{$this->id}/{$uuid}";
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->trashed() ? 'В архиве' : 'Активна';
    }

    public function getInArchiveAttribute(): bool
    {
        return $this->trashed();
    }

    public function setInArchiveAttribute($v): void
    {
        $this->deleted_at = $v ? ($this->deleted_at ?? now()) : null;
    }

    public function getSkillNamesAttribute(): string
    {
        return implode(', ', $this->skills ?? []);
    }

    public function getToolNamesAttribute(): string
    {
        return implode(', ', $this->tools ?? []);
    }

    public function setSkillNamesAttribute($value): void
    {
        $this->skills = $this->tags($value);
    }

    public function setToolNamesAttribute($value): void
    {
        $this->tools = $this->tags($value);
    }

    private function tags($value): array
    {
        return collect(explode(',', (string) $value))->map(fn ($v) => trim($v))->filter()->unique(fn ($v) => mb_strtolower($v))->values()->all();
    }

    public function setUploadPdfAttribute($value): void
    {
        if ($value && request()->hasFile('upload_pdf')) {
            $this->resume = $value;
            $this->resume_name = request()->file('upload_pdf')->getClientOriginalName();
            $this->download_allowed = false;
        }
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function casts(): array
    {
        return ['projects' => 'array', 'jobs' => 'array', 'events' => 'array', 'skills' => 'array', 'tools' => 'array', 'download_allowed' => 'boolean', 'course' => 'integer', 'experience_months' => 'integer', 'contest' => 'boolean', 'hackathon' => 'boolean'];
    }
}
