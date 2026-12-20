<?php

namespace App\MoonShine\Resources\Vacancy\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;

final class VacancyIndexPage extends IndexPage
{
    protected function fields(): iterable
    {
        return [
            Text::make('Вакансия', 'title')->sortable(), Text::make('Компания', 'company')->sortable(),
            Switcher::make('Опубликована', 'published'),
            Switcher::make('Показывать студентам', 'visible_to_students')->updateOnPreview(),
        ];
    }
}
