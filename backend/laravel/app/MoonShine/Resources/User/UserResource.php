<?php

namespace App\MoonShine\Resources\User;

use App\Modules\Auth\Models\User;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Support\Attributes\Icon;
use MoonShine\Support\Enums\Action;
use MoonShine\Support\ListOf;

#[Icon('users')]
final class UserResource extends ModelResource
{
    protected string $model = User::class;

    protected string $title = 'Пользователи';

    protected string $column = 'email';

    protected function pages(): array
    {
        return [Pages\UserIndexPage::class, Pages\UserFormPage::class];
    }

    protected function activeActions(): ListOf
    {
        return parent::activeActions()->except(Action::VIEW);
    }

    protected function search(): array
    {
        return ['email'];
    }
}
