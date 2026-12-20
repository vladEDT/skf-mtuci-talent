<?php

namespace App\Modules\Shortlist\Http\Controllers;

use App\Modules\Shortlist\Http\Resources\ShortlistResource;
use App\Modules\Shortlist\Models\Shortlist;
use App\Modules\Student\Http\Requests\StudentIdsRequest;
use App\Modules\Student\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

final class ShortlistController
{
    private function details(Request $request): array
    {
        return $request->validate(['company' => 'required|string|max:120', 'title' => 'required|string|max:120']);
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $text = $request->validate(['q' => 'nullable|string|max:250'])['q'] ?? '';
        $query = Shortlist::where('user_id', $request->user()->id)->with('students');
        if ($text !== '') {
            $query->whereRaw("lower(company || ' ' || title) like ? escape '!'", ['%'.strtr(mb_strtolower($text), ['!' => '!!', '%' => '!%', '_' => '!_']).'%']);
        }

        return ShortlistResource::collection($query->latest('updated_at')->orderByDesc('id')->get());
    }

    public function create(StudentIdsRequest $request): ShortlistResource
    {
        $list = new Shortlist($this->details($request));
        $list->user_id = $request->user()->id;
        DB::transaction(function () use ($request, $list) {
            $list->save();
            $list->students()->attach($request->validated('ids'));
        });

        return new ShortlistResource($list);
    }

    public function rename(Request $request, Shortlist $shortlist): ShortlistResource
    {
        $shortlist->update($this->details($request));

        return new ShortlistResource($shortlist);
    }

    public function append(StudentIdsRequest $request, Shortlist $shortlist): ShortlistResource
    {
        DB::transaction(function () use ($request, $shortlist) {
            $list = Shortlist::lockForUpdate()->findOrFail($shortlist->id);
            $list->students()->syncWithoutDetaching($request->validated('ids'));
            $list->touch();
        });

        return new ShortlistResource($shortlist->refresh());
    }

    public function remove(Shortlist $shortlist, Student $student): Response
    {
        abort_unless($student->moderation_status === 'approved', 403);
        $shortlist->students()->detach($student->id);
        $shortlist->touch();

        return response()->noContent();
    }

    public function destroy(Shortlist $shortlist): Response
    {
        $shortlist->delete();

        return response()->noContent();
    }
}
