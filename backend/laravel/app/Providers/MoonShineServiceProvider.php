<?php

namespace App\Providers;

use App\MoonShine\Resources\DirectoryEntry\DirectoryEntryResource;
use App\MoonShine\Resources\Shortlist\ShortlistResource;
use App\MoonShine\Resources\Student\StudentResource;
use App\MoonShine\Resources\User\UserResource;
use Illuminate\Support\ServiceProvider;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Laravel\Resources\MoonShineUserResource;
use MoonShine\Laravel\Resources\MoonShineUserRoleResource;

final class MoonShineServiceProvider extends ServiceProvider
{
    public function boot(CoreContract $core): void
    {
        $core->resources([StudentResource::class, DirectoryEntryResource::class, UserResource::class, ShortlistResource::class, MoonShineUserResource::class, MoonShineUserRoleResource::class])->pages([...$core->getConfig()->getPages()]);
    }
}
