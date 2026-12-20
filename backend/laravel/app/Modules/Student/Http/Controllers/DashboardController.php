<?php

namespace App\Modules\Student\Http\Controllers;

use App\Modules\Student\Actions\GenerateResume;
use App\Modules\Student\Actions\StudentDashboard;
use App\Modules\Student\Actions\UpdateJobStatus;
use App\Modules\Student\Http\Requests\JobStatusRequest;
use App\Modules\Student\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class DashboardController
{
    public function resume(Request $request, GenerateResume $generate): Response
    {
        $student = Student::where('user_id', $request->user()->id)->firstOrFail();
        $pdf = $generate->handle($student, $request->boolean('contact') ? $request->user()->email : null);

        return response($pdf, 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="resume.pdf"', 'Cache-Control' => 'private, no-store']);
    }

    public function show(Request $request, StudentDashboard $dashboard): JsonResponse
    {
        $days = $request->validate(['days' => 'integer|in:7,30,90'])['days'] ?? 30;
        $student = Student::where('user_id', $request->user()->id)->first();

        return response()->json(['data' => $student ? $dashboard->handle($student, (int) $days) : null])->header('Cache-Control', 'private, no-store');
    }

    public function update(JobStatusRequest $request, UpdateJobStatus $action): Response
    {
        $action->handle($request->user(), $request->validated('job_status'));

        return response()->noContent();
    }
}
