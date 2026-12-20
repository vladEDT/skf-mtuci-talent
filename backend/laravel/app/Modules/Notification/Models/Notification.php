<?php

namespace App\Modules\Notification\Models;

use Illuminate\Database\Eloquent\Model;

final class Notification extends Model
{
    protected $fillable = ['user_id', 'kind', 'title', 'body', 'path'];

    protected $hidden = ['user_id', 'updated_at'];
}
