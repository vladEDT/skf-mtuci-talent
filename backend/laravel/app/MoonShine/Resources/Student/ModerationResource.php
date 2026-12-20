<?php

namespace App\MoonShine\Resources\Student;

use Illuminate\Contracts\Database\Eloquent\Builder;
use MoonShine\Support\Attributes\Icon;
use MoonShine\Support\Enums\Action;
use MoonShine\Support\ListOf;

#[Icon('clipboard-document-check')]
final class ModerationResource extends StudentResource
{
    protected string $title = 'Модерация студентов';

    protected function activeActions(): ListOf
    {
        return parent::activeActions()->except(Action::CREATE, Action::DELETE, Action::MASS_DELETE);
    }

    protected function modifyQueryBuilder(Builder $builder): Builder
    {
        return $builder->where('moderation_status', 'pending')->oldest('updated_at');
    }

    protected function modifyItemQueryBuilder(Builder $builder): Builder
    {
        return $builder->where('moderation_status', 'pending');
    }
}
