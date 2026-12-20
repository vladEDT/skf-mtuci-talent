<?php

namespace App\Modules\Vacancy\Http\Controllers;

use App\Modules\Student\Models\ModerationSetting;
use App\Modules\Vacancy\Actions\FindCandidates;
use App\Modules\Vacancy\Actions\SaveVacancy;
use App\Modules\Vacancy\Actions\SearchVacancies;
use App\Modules\Vacancy\Http\Requests\VacancyRequest;
use App\Modules\Vacancy\Http\Resources\CandidateResource;
use App\Modules\Vacancy\Http\Resources\VacancyResource;
use App\Modules\Vacancy\Models\Vacancy;
use App\Support\FilterValues;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class VacancyController
{
    public function index(Request $request, SearchVacancies $search): JsonResponse
    {
        $user = $request->user();
        $visible = ModerationSetting::showVacancies();
        abort_unless($user->isStaff() ? $user->managesVacancies() : $visible, 403);
        $filters = $request->validate(['recommended' => 'boolean', 'q' => 'nullable|string|max:250', 'status' => 'nullable|in:published,draft', 'page' => 'integer|min:1|max:100000']) + FilterValues::validated($request, ['format' => [3, 'string|in:remote,office,hybrid'], 'kind' => [3, 'string|in:internship,full,part']]);
        $status = $filters['status'] ?? 'published';
        abort_if($user->isStaff() && $request->boolean('recommended'), 403);
        abort_if($status === 'draft' && ! $user->managesVacancies(), 403);
        $page = $search->handle($filters, $status, $user);

        return response()->json(['show_vacancies' => $visible, 'can_apply' => ! $user->isStaff() && $user->profile()->withoutTrashed()->approved()->exists(), 'data' => VacancyResource::collection($page->items()), 'total' => $page->total()])->header('Cache-Control', 'private, no-store');
    }

    public function candidates(Request $request, int $id, FindCandidates $find): JsonResponse
    {
        abort_unless($request->user()->managesVacancies(), 403);
        $request->validate(['page' => 'integer|min:1|max:100000']);
        $job = Vacancy::findOrFail($id);
        $rows = $find->handle($job, $request->integer('page', 1));

        return response()->json(['vacancy' => $job->only(['id', 'title', 'company', 'required_skills']), 'data' => CandidateResource::collection($rows->items()), 'total' => $rows->total()])->header('Cache-Control', 'private, no-store');
    }

    public function store(VacancyRequest $request): JsonResponse
    {
        return $this->save($request, new Vacancy);
    }

    public function update(VacancyRequest $request, int $id): JsonResponse
    {
        return $this->save($request, Vacancy::findOrFail($id));
    }

    private function save(VacancyRequest $request, Vacancy $vacancy): JsonResponse
    {
        $new = ! $vacancy->exists;
        app(SaveVacancy::class)->handle($vacancy, $request->validated());

        return response()->json(['data' => new VacancyResource($vacancy)], $new ? 201 : 200);
    }

    public function destroy(Request $request, int $id): Response
    {
        abort_unless($request->user()->managesVacancies(), 403);
        Vacancy::findOrFail($id)->delete();

        return response()->noContent();
    }
}
