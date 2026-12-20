<?php

namespace App\MoonShine\Resources\Setting\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\Switcher;

final class SettingIndexPage extends IndexPage
{
    protected function fields(): iterable
    {
        return [Switcher::make('Модерация студентов', 'enabled')->updateOnPreview(), Switcher::make('Показывать вакансии студентам', 'show_vacancies')->updateOnPreview()];
    }
}
