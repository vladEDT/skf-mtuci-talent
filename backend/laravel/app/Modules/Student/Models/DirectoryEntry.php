<?php

namespace App\Modules\Student\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['kind', 'label'])]
final class DirectoryEntry extends Model
{
    public const TYPES = ['program' => 'Специальность', 'skills' => 'Навык', 'tools' => 'Инструмент', 'interests' => 'Интерес', 'study_group' => 'Группа'];
}
