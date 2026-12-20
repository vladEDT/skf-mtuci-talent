<?php

namespace App\Modules\Shortlist\Actions;

use App\Modules\Notification\Actions\Notify;
use App\Modules\Shortlist\Models\Shortlist;
use App\Modules\Shortlist\Models\ShortlistShare;
use Illuminate\Support\Facades\DB;

final class ShareShortlist
{
    public function handle(Shortlist $list, int $recipient): void
    {
        DB::transaction(function () use ($list, $recipient) {
            $list = Shortlist::where('user_id', $list->user_id)->lockForUpdate()->findOrFail($list->id);
            $share = ShortlistShare::firstOrCreate(['shortlist_id' => $list->id, 'sender_id' => $list->user_id, 'recipient_id' => $recipient]);
            $owner = $list->owner;
            $sender = trim($owner->first_name.' '.$owner->last_name) ?: $owner->email;
            app(Notify::class)->handle($recipient, 'shortlist', 'Вам отправили подборку', "$sender · $list->company · $list->title", "/shared/$share->id");
        });
    }
}
