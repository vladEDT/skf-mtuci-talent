<?php

namespace App\MoonShine\Layouts;

use App\MoonShine\Resources\DirectoryEntry\DirectoryEntryResource;
use App\MoonShine\Resources\Shortlist\ShortlistResource;
use App\MoonShine\Resources\Student\StudentResource;
use App\MoonShine\Resources\User\UserResource;
use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\MenuManager\MenuItem;

final class MoonShineLayout extends AppLayout
{
    protected function menu(): array
    {
        return [MenuItem::make(StudentResource::class), MenuItem::make(DirectoryEntryResource::class), MenuItem::make(UserResource::class), MenuItem::make(ShortlistResource::class), ...parent::menu()];
    }
}
