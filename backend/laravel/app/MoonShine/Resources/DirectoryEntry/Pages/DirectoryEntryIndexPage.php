<?php

namespace App\MoonShine\Resources\DirectoryEntry\Pages;

use App\Modules\Student\Models\DirectoryEntry;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;

final class DirectoryEntryIndexPage extends IndexPage
{
    protected function fields(): iterable
    {
        return [ID::make()->sortable(), Select::make('Раздел', 'kind')->options(DirectoryEntry::TYPES)->sortable(), Text::make('Значение', 'label')->sortable()];
    }
}
