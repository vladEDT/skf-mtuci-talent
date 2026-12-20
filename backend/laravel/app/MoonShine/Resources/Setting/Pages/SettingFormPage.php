<?php

namespace App\MoonShine\Resources\Setting\Pages;

use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Fields\Switcher;

final class SettingFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [Switcher::make('Модерация студентов', 'enabled')->hint('При выключении новые и изменённые студентами анкеты сразу попадают в каталог. Статусы остальных анкет сохраняются.'), Switcher::make('Показывать вакансии студентам', 'show_vacancies')->hint('При выключении раздел и отклики недоступны студентам. Настройки отдельных вакансий сохраняются.')];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return ['enabled' => ['required', 'boolean'], 'show_vacancies' => ['sometimes', 'boolean']];
    }
}
