<?php

namespace App\Modules\Student\Http\Controllers;

use App\Modules\Student\Actions\ExportStudents;
use App\Modules\Student\Http\Requests\StudentIdsRequest;
use App\Modules\Student\Models\Student;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ExportStudentsController
{
    public function __invoke(StudentIdsRequest $request, ExportStudents $export): StreamedResponse
    {
        $ids = $request->validated('ids');
        $students = Student::approved()->findMany($ids)->keyBy('id');
        abort_if($students->count() !== count($ids), 409);

        return response()->streamDownload(fn () => $export->handle(collect($ids)->map(fn ($id) => $students[$id])), 'students.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'Cache-Control' => 'private, no-store']);
    }
}
