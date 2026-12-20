<?php

namespace App\MoonShine\Resources\Setting;

use App\Modules\Student\Models\ModerationSetting;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Support\Attributes\Icon;
use MoonShine\Support\Enums\Action;
use MoonShine\Support\ListOf;

#[Icon('cog-6-tooth')]
final class SettingResource extends ModelResource
{
    protected string $model = ModerationSetting::class;

    protected string $title = 'Настройки';

    protected string $column = 'id';

    protected function pages(): array
    {
        return [Pages\SettingIndexPage::class, Pages\SettingFormPage::class];
    }

    protected function activeActions(): ListOf
    {
        return parent::activeActions()->except(Action::CREATE, Action::VIEW, Action::DELETE, Action::MASS_DELETE);
    }
}
