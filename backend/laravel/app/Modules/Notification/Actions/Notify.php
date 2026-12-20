<?php

namespace App\Modules\Notification\Actions;

use App\Modules\Notification\Models\Notification;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

use function Illuminate\Support\defer;

final class Notify
{
    public function handle(int $userId, string $kind, string $title, string $body, ?string $path = null): void
    {
        Notification::create(['user_id' => $userId] + compact('kind', 'title', 'body', 'path'));
        $this->refresh($userId);
    }

    public function refresh(int $userId): void
    {
        if (app()->runningUnitTests()) {
            return;
        }
        DB::afterCommit(fn () => defer(static function () use ($userId) {
            try {
                Broadcast::connection('reverb')->broadcast([new PrivateChannel("inbox.$userId")], 'inbox.changed', []);
            } catch (Throwable $error) {
                Log::warning('Не удалось обновить уведомления через Reverb', ['error' => $error::class]);
            }
        }, 'inbox-'.$userId, true));
    }
}
