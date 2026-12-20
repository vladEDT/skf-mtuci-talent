<?php

namespace App\MoonShine\Layouts;

use App\MoonShine\Resources\DirectoryEntry\DirectoryEntryResource;
use App\MoonShine\Resources\Setting\SettingResource;
use App\MoonShine\Resources\Shortlist\ShortlistResource;
use App\MoonShine\Resources\Student\ModerationResource;
use App\MoonShine\Resources\Student\StudentResource;
use App\MoonShine\Resources\User\UserResource;
use App\MoonShine\Resources\Vacancy\VacancyResource;
use MoonShine\Laravel\Components\Layout\Profile;
use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\MenuManager\MenuGroup;
use MoonShine\MenuManager\MenuItem;

final class MoonShineLayout extends AppLayout
{
    use WithTalentBrand;

    protected function getProfileComponent(): Profile
    {
        return parent::getProfileComponent()->avatarPlaceholder($this->getAssetManager()->getAsset('/mark.svg'));
    }

    protected function getFooterMenu(): array
    {
        return [];
    }

    protected function getFooterCopyright(): string
    {
        return '© '.now()->year.' Талант СКФ МТУСИ';
    }

    protected function menu(): array
    {
        return [
            MenuItem::make(StudentResource::class),
            MenuItem::make(ModerationResource::class),
            MenuItem::make(ShortlistResource::class),
            MenuItem::make(VacancyResource::class),
            MenuGroup::make('Управление', [
                MenuItem::make(UserResource::class),
                MenuItem::make(DirectoryEntryResource::class),
                MenuItem::make(SettingResource::class),
            ]),
            ...parent::menu(),
        ];
    }
}
