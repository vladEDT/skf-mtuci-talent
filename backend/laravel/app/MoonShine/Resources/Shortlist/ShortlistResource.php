<?php

namespace App\MoonShine\Resources\Shortlist;

use App\Modules\Shortlist\Models\Shortlist;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Support\Attributes\Icon;
use MoonShine\Support\Enums\Action;
use MoonShine\Support\ListOf;

#[Icon('briefcase')]
final class ShortlistResource extends ModelResource
{
    protected string $model = Shortlist::class;

    protected string $title = 'Подборки компаний';

    protected string $column = 'title';

    protected function pages(): array
    {
        return [Pages\ShortlistIndexPage::class, Pages\ShortlistFormPage::class];
    }

    protected function activeActions(): ListOf
    {
        return parent::activeActions()->except(Action::VIEW);
    }

    protected function search(): array
    {
        return ['company', 'title'];
    }
}
