<?php

use App\Modules\Student\Http\Controllers\DirectoryController;
use App\Modules\Student\Http\Controllers\ExportStudentsController;
use App\Modules\Student\Http\Controllers\StudentController;
use App\Modules\Student\Models\Student;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum', 'abilities:api'])->prefix('api/v1/students')->controller(StudentController::class)->group(function () {
    Route::get('/directory', DirectoryController::class);
    Route::post('/search', 'index')->can('viewAny', Student::class);
    Route::post('/export', ExportStudentsController::class)->can('viewAny', Student::class);
    Route::get('/', 'index')->can('viewAny', Student::class);
    Route::post('/', 'save')->can('create', Student::class);
    Route::get('/{student}', 'show')->whereNumber('student')->can('view', 'student');
    Route::put('/{student}', 'save')->whereNumber('student')->can('update', 'student');
    Route::get('/{student}/diplomas/{diploma}', 'diploma')->whereNumber('student')->whereUuid('diploma')->can('view', 'student');
    Route::get('/{student}/resume', 'resume')->whereNumber('student')->can('view', 'student');
});
