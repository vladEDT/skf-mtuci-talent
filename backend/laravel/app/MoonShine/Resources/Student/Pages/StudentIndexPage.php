<?php

namespace App\MoonShine\Resources\Student\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;

final class StudentIndexPage extends IndexPage
{
    protected function fields(): iterable
    {
        return [ID::make()->sortable(), Text::make('ФИО', 'name')->sortable(), Text::make('Группа', 'study_group'), Number::make('Курс', 'course')->sortable(), Text::make('Направление', 'program'), Number::make('Опыт, мес.', 'experience_months')->sortable(), Text::make('Модерация', 'moderation_label'), Text::make('Статус', 'status_label')];
    }
}
