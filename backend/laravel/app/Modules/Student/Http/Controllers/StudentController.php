<?php

namespace App\Modules\Student\Http\Controllers;

use App\Modules\Student\Actions\SaveStudent;
use App\Modules\Student\Actions\SearchStudents;
use App\Modules\Student\Http\Requests\SaveStudentRequest;
use App\Modules\Student\Http\Resources\StudentResource;
use App\Modules\Student\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class StudentController
{
    public function index(Request $request, SearchStudents $search): AnonymousResourceCollection
    {
        $filters = $request->validate(['ids' => 'array|max:3000', 'ids.*' => 'integer|min:1', 'sort' => 'in:experience_desc,experience_asc', 'activity' => 'in:hackathon,contest', 'q' => 'nullable|string|max:250', 'tags' => 'array|max:40', 'tags.*' => 'string|max:70', 'course' => 'integer|between:1,6', 'study_group' => 'string|max:40', 'program' => 'string|max:200']);

        $response = StudentResource::collection($search->handle($filters));

        return $request->boolean('facets') ? $response->additional(['facets' => $search->facets()]) : $response;
    }

    public function show(Student $student): StudentResource
    {
        return new StudentResource($student);
    }

    public function save(SaveStudentRequest $request, SaveStudent $save, ?Student $student = null): StudentResource
    {
        return new StudentResource($save->handle($student ?? new Student, $request->validated(), $request->user()));
    }

    public function diploma(Student $student, string $diploma): StreamedResponse
    {
        abort_unless(in_array($diploma, array_column($student->events ?? [], 'diploma'), true), 404);
        $disk = Storage::disk('local');
        $path = $student->diplomaPath($diploma);
        abort_unless($disk->exists($path), 404);

        $mime = $disk->mimeType($path);
        $extension = match ($mime) {
            'application/pdf' => 'pdf','image/jpeg' => 'jpg','image/png' => 'png','image/webp' => 'webp',default => abort(404)
        };

        return $disk->response($path, 'diploma.'.$extension, ['Content-Type' => $mime, 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function resume(Request $request, Student $student): StreamedResponse
    {
        $download = $request->boolean('download');
        abort_if($download && ! $student->download_allowed, 403);
        $disk = Storage::disk('local');
        abort_unless($student->resume && $disk->exists($student->resume), 404);

        return $disk->response($student->resume, "resume-{$student->id}.pdf", ['Content-Type' => 'application/pdf', 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff'], $download ? 'attachment' : 'inline');
    }
}
