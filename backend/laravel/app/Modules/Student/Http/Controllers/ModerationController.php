<?php

namespace App\Modules\Student\Http\Controllers;

use App\Modules\Student\Actions\ReviewStudent;
use App\Modules\Student\Http\Requests\ReviewStudentRequest;
use App\Modules\Student\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class ModerationController
{
    public function index(Request $request): JsonResponse
    {
        $filter = $request->validate(['status' => 'in:pending,rejected', 'page' => 'integer|min:1']);
        $queue = Student::where('moderation_status', $filter['status'] ?? 'pending')
            ->orderBy('updated_at')->orderBy('id')
            ->paginate(12, ['id', 'name', 'course', 'program', 'study_group', 'avatar', 'moderation_status']);

        return response()->json(['data' => $queue->items(), 'total' => $queue->total(), 'per_page' => $queue->perPage()]);
    }

    public function decide(ReviewStudentRequest $request, Student $student, ReviewStudent $review): Response
    {
        $review->handle($student, $request->validated());

        return response()->noContent();
    }
}
