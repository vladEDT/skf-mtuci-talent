<?php

namespace App\MoonShine\Resources\User\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\Email;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Select;

final class UserIndexPage extends IndexPage
{
    protected function fields(): iterable
    {
        return [ID::make()->sortable(), Email::make('Почта', 'email')->sortable(), Select::make('Роль', 'role')->options(['staff' => 'Сотрудник', 'student' => 'Студент'])];
    }
}
