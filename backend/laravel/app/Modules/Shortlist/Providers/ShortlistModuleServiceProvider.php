<?php

namespace App\Modules\Shortlist\Providers;

use Illuminate\Support\ServiceProvider;

final class ShortlistModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
    }
}
