<?php

namespace App\Modules\Notification\Http\Controllers;

use App\Modules\Notification\Actions\Notify;
use App\Modules\Notification\Models\Notification;
use App\Modules\Student\Models\ModerationSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Broadcast;

final class NotificationController
{
    public function index(Request $request): JsonResponse
    {
        $query = Notification::where('user_id', $request->user()->id)->unless($request->user()->managesVacancies(), fn ($q) => $q->where('kind', '!=', 'application'))->unless($request->user()->canModerate(), fn ($q) => $q->where('kind', '!=', 'moderation'));
        $before = $request->validate(['before' => 'integer|min:1'])['before'] ?? null;
        $unread = (clone $query)->whereNull('read_at')->count();
        $items = $query->when($before, fn ($q) => $q->where('id', '<', $before))->latest('id')->limit(21)->get();

        return response()->json(['data' => $items->take(20)->values(), 'more' => $items->count() > 20, 'unread' => $unread, 'permissions' => $request->user()->profileAccess() + ['show_vacancies' => ModerationSetting::showVacancies(), 'can_moderate' => $request->user()->canModerate(), 'can_manage_vacancies' => $request->user()->managesVacancies()]])->header('Cache-Control', 'private, no-store');
    }

    public function subscribe(Request $request): mixed
    {
        $request->validate(['channel_name' => 'required|string|max:80', 'socket_id' => ['required', 'string', 'max:80', 'regex:/^\d+\.\d+$/']]);
        abort_unless($request->channel_name === 'private-inbox.'.$request->user()->id, 403);

        return Broadcast::connection('reverb')->auth($request);
    }

    public function read(Request $request, int $id, Notify $notify): Response
    {
        $userId = $request->user()->id;
        $item = Notification::where('user_id', $userId)->findOrFail($id);
        if (! $item->read_at) {
            $item->read_at = now();
            $item->save();
            $notify->refresh($userId);
        }

        return response()->noContent();
    }

    public function readAll(Request $request, Notify $notify): Response
    {
        $userId = $request->user()->id;
        Notification::where('user_id', $userId)->whereNull('read_at')->update(['read_at' => now()]);
        $notify->refresh($userId);

        return response()->noContent();
    }
}
