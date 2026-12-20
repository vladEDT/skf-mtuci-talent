<?php

namespace App\Modules\Vacancy\Providers;

use Illuminate\Support\ServiceProvider;

final class VacancyModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
    }
}
