<?php

namespace App\Modules\Shortlist\Actions;

use App\Modules\Shortlist\Models\Shortlist;
use App\Modules\Shortlist\Models\ShortlistShare;
use Illuminate\Support\Facades\DB;

final class CopyShortlist
{
    public function handle(ShortlistShare $share): Shortlist
    {
        return DB::transaction(function () use ($share) {
            $share = ShortlistShare::lockForUpdate()->findOrFail($share->id);
            $source = $share->shortlist()->where('user_id', $share->sender_id)->lockForUpdate()->firstOrFail();
            if ($share->copy_id && ($existing = Shortlist::where('user_id', $share->recipient_id)->find($share->copy_id))) {
                return $existing;
            }
            $ids = $source->students()->pluck('students.id');
            abort_if($ids->isEmpty(), 422);
            $list = new Shortlist($source->only(['title', 'company']));
            $list->user_id = $share->recipient_id;
            $list->save();
            $list->students()->attach($ids);
            $share->copy_id = $list->id;
            $share->save();

            return $list;
        });
    }
}
