<?php

namespace App\Modules\Shortlist\Http\Controllers;

use App\Modules\Auth\Models\User;
use App\Modules\Shortlist\Actions\CopyShortlist;
use App\Modules\Shortlist\Actions\ShareShortlist;
use App\Modules\Shortlist\Http\Requests\ShareRequest;
use App\Modules\Shortlist\Http\Resources\ShortlistResource;
use App\Modules\Shortlist\Models\Shortlist;
use App\Modules\Shortlist\Models\ShortlistShare;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class ShareController
{
    public function recipients(Request $request): JsonResponse
    {
        $q = $request->validate(['q' => 'nullable|string|max:120'])['q'] ?? '';
        $users = User::where('role', 'staff')->whereKeyNot($request->user()->id)
            ->when($q !== '', fn ($builder) => $builder->whereRaw("lower(coalesce(first_name,'') || ' ' || coalesce(last_name,'') || ' ' || email) like ?", ['%'.mb_strtolower($q).'%']))
            ->orderBy('email')->limit(30)->get(['id', 'first_name', 'last_name', 'email']);

        return response()->json(['data' => $users]);
    }

    public function send(ShareRequest $request, Shortlist $shortlist, ShareShortlist $action): Response
    {
        $action->handle($shortlist, $request->integer('recipient_id'));

        return response()->noContent();
    }

    private function received(Request $request, int $id): ShortlistShare
    {
        $share = ShortlistShare::where('recipient_id', $request->user()->id)->findOrFail($id);
        abort_unless($share->shortlist->user_id === $share->sender_id, 404);

        return $share;
    }

    public function show(Request $request, int $id): ShortlistResource
    {
        $share = $this->received($request, $id);

        return (new ShortlistResource($share->shortlist))->additional(['copy_id' => Shortlist::where('user_id', $request->user()->id)->whereKey($share->copy_id)->value('id')]);
    }

    public function copy(Request $request, int $id, CopyShortlist $action): ShortlistResource
    {
        return new ShortlistResource($action->handle($this->received($request, $id)));
    }
}
