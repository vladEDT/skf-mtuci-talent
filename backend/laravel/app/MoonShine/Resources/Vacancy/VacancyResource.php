<?php

namespace App\MoonShine\Resources\Vacancy;

use App\Modules\Vacancy\Models\Vacancy;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Support\Attributes\Icon;
use MoonShine\Support\Enums\Action;
use MoonShine\Support\ListOf;

#[Icon('briefcase')]
final class VacancyResource extends ModelResource
{
    protected string $model = Vacancy::class;

    protected string $title = 'Вакансии';

    protected string $column = 'title';

    protected function pages(): array
    {
        return [Pages\VacancyIndexPage::class, Pages\VacancyFormPage::class];
    }

    protected function activeActions(): ListOf
    {
        return parent::activeActions()->except(Action::VIEW);
    }

    protected function search(): array
    {
        return ['title', 'company'];
    }
}
