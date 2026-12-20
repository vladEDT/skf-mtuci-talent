<?php

namespace App\Modules\Shortlist\Models;

use App\Modules\Student\Actions\RecordActivity;
use App\Modules\Student\Models\Student;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

final class ShortlistStudents extends BelongsToMany
{
    public function attach($ids, array $attributes = [], $touch = true): void
    {
        parent::attach($ids, $attributes, $touch);
        $keys = array_keys($this->formatRecordsList($this->parseIds($ids)));
        if (! $keys) {
            return;
        }
        $now = now();
        $rows = Student::approved()->whereKey($keys)->whereNotNull('user_id')
            ->where('user_id', '!=', $this->parent->user_id)
            ->select(['id', 'user_id'])->selectRaw('? as actor_id, ? as kind, ? as day, ? as source_id, ? as created_at', [
                $this->parent->user_id, 'shortlist', $now->copy()->timezone(RecordActivity::TIMEZONE)->toDateString(), $this->parent->id, $now,
            ]);
        DB::table('student_activities')->insertOrIgnoreUsing(['student_id', 'owner_id', 'actor_id', 'kind', 'day', 'source_id', 'created_at'], $rows->toBase());
    }
}
