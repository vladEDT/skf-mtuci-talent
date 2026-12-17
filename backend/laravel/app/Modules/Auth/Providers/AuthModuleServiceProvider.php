<?php

namespace App\Modules\Auth\Providers;

use App\Modules\Auth\Models\User;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;

final class AuthModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        config(['auth.providers.users.model' => User::class, 'sanctum.guard' => [], 'session.driver' => $this->app->runningUnitTests() ? 'array' : 'redis', 'session.cookie' => 'mtuci_admin']);
    }

    public function boot(): void
    {
        $this->app['router']->aliasMiddleware('abilities', CheckAbilities::class);
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
    }
}
