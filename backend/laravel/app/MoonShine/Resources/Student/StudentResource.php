<?php

namespace App\MoonShine\Resources\Student;

use App\Modules\Student\Models\Student;
use Illuminate\Contracts\Database\Eloquent\Builder;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Support\Attributes\Icon;
use MoonShine\Support\Enums\Action;
use MoonShine\Support\ListOf;

#[Icon('academic-cap')]
final class StudentResource extends ModelResource
{
    protected string $model = Student::class;

    protected string $title = 'Анкеты студентов';

    protected string $column = 'name';

    protected function pages(): array
    {
        return [Pages\StudentIndexPage::class, Pages\StudentFormPage::class];
    }

    protected function activeActions(): ListOf
    {
        return parent::activeActions()->except(Action::VIEW);
    }

    protected function search(): array
    {
        return ['name', 'program', 'study_group'];
    }

    protected function modifyItemQueryBuilder(Builder $builder): Builder
    {
        return $builder->withTrashed();
    }

    protected function modifyQueryBuilder(Builder $builder): Builder
    {
        return $builder->withTrashed();
    }
}
