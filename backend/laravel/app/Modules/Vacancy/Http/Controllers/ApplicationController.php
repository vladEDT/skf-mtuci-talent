<?php

namespace App\Modules\Vacancy\Http\Controllers;

use App\Modules\Vacancy\Actions\ApplyToVacancy;
use App\Modules\Vacancy\Actions\ChangeApplicationStatus;
use App\Modules\Vacancy\Http\Requests\ApplicationRequest;
use App\Modules\Vacancy\Http\Requests\ChangeApplicationStatusRequest;
use App\Modules\Vacancy\Http\Resources\ApplicationResource;
use App\Modules\Vacancy\Http\Resources\MyApplicationResource;
use App\Modules\Vacancy\Models\Vacancy;
use App\Modules\Vacancy\Models\VacancyApplication;
use App\Support\FilterValues;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

final class ApplicationController
{
    public function store(ApplicationRequest $request, int $id, ApplyToVacancy $apply): Response
    {
        $apply->handle($id, $request->user(), $request->validated('message'));

        return response()->noContent();
    }

    public function update(ChangeApplicationStatusRequest $request, int $id, int $application, ChangeApplicationStatus $change): Response
    {
        $change->handle($id, $application, $request->validated());

        return response()->noContent();
    }

    public function mine(Request $request): JsonResponse
    {
        abort_if($request->user()->isStaff(), 403);
        $filters = $request->validate(['page' => 'integer|min:1|max:100000', 'application' => 'integer|min:1']) + FilterValues::validated($request, ['status' => [count(VacancyApplication::STATUSES), ['string', Rule::in(array_keys(VacancyApplication::STATUSES))]]]);
        $query = VacancyApplication::where('user_id', $request->user()->id);
        if (isset($filters['application'])) {
            $query->whereKey($filters['application']);
        }
        if (isset($filters['status'])) {
            $query->whereIn('status', $filters['status']);
        }
        $items = $query->with('vacancy:id,company,logo')->latest('updated_at')->latest('id')->paginate(10);

        return response()->json(['data' => MyApplicationResource::collection($items->items()), 'total' => $items->total()])->header('Cache-Control', 'private, no-store');
    }

    public function index(Request $request, int $id): JsonResponse
    {
        abort_unless($request->user()->managesVacancies(), 403);
        $request->validate(['page' => 'integer|min:1|max:100000']);
        $job = Vacancy::findOrFail($id);
        $items = $job->applications()->visible()->with('student')->latest('id')->paginate(10);

        return response()->json(['vacancy' => $job->only(['id', 'title', 'company', 'published_at']), 'data' => ApplicationResource::collection($items->items()), 'total' => $items->total()])->header('Cache-Control', 'private, no-store');
    }
}
