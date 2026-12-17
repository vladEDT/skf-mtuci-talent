<?php

namespace App\MoonShine\Resources\Shortlist\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

final class ShortlistIndexPage extends IndexPage
{
    protected function fields(): iterable
    {
        return [ID::make()->sortable(), Text::make('Компания', 'company')->sortable(), Text::make('Название', 'title'), Text::make('Сотрудник', 'owner.email')];
    }
}
