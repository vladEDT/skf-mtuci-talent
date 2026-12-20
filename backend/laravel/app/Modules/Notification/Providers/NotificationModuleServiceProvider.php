<?php

namespace App\Modules\Notification\Providers;

use App\Modules\Auth\Models\User;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

final class NotificationModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        $secret = hash_hmac('sha256', 'talent-reverb-v1', (string) config('app.key'));
        $host = parse_url(config('app.url'), PHP_URL_HOST);
        config([
            'broadcasting.connections.reverb' => [
                'driver' => 'reverb', 'key' => 'talent', 'app_id' => 'talent', 'secret' => $secret,
                'options' => ['host' => 'reverb', 'port' => 8080, 'scheme' => 'http', 'useTLS' => false],
                'client_options' => ['timeout' => 2, 'connect_timeout' => 1],
            ],
            'reverb.apps.apps.0.key' => 'talent',
            'reverb.apps.apps.0.app_id' => 'talent',
            'reverb.apps.apps.0.secret' => $secret,
            'reverb.apps.apps.0.allowed_origins' => $host === 'localhost' ? ['localhost', '127.0.0.1'] : [$host],
            'reverb.apps.apps.0.accept_client_events_from' => 'none',
        ]);
        if (config('app.key')) {
            Broadcast::connection('reverb')->channel('inbox.{id}', fn (User $user, string $id) => (string) $user->id === $id);
        }
    }
}
