<?php

namespace App\MoonShine\Resources\DirectoryEntry;

use App\Modules\Student\Models\DirectoryEntry;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Support\Attributes\Icon;
use MoonShine\Support\Enums\Action;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\Select;

#[Icon('book-open')]
final class DirectoryEntryResource extends ModelResource
{
    protected string $model = DirectoryEntry::class;

    protected string $title = 'Справочники';

    protected string $column = 'label';

    protected function pages(): array
    {
        return [Pages\DirectoryEntryIndexPage::class, Pages\DirectoryEntryFormPage::class];
    }

    protected function activeActions(): ListOf
    {
        return parent::activeActions()->except(Action::VIEW);
    }

    protected function search(): array
    {
        return ['label'];
    }

    protected function filters(): iterable
    {
        return [Select::make('Раздел', 'kind')->options(DirectoryEntry::TYPES)->nullable()];
    }
}
