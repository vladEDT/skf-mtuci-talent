<?php

namespace App\Modules\Shortlist\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ShortlistShare extends Model
{
    protected $fillable = ['shortlist_id', 'recipient_id', 'sender_id'];

    public function shortlist(): BelongsTo
    {
        return $this->belongsTo(Shortlist::class);
    }
}
