<?php

namespace App\Modules\Student\Models;

use Illuminate\Database\Eloquent\Model;

final class ModerationSetting extends Model
{
    public $timestamps = false;

    protected $fillable = ['enabled', 'show_vacancies'];

    protected function casts(): array
    {
        return ['enabled' => 'boolean', 'show_vacancies' => 'boolean'];
    }

    public static function showVacancies(): bool
    {
        return self::find(1)?->show_vacancies ?? true;
    }

    public static function enabled(): bool
    {
        return self::find(1)?->enabled ?? true;
    }
}
