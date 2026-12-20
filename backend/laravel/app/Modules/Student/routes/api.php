<?php

use App\Modules\Student\Http\Controllers\DashboardController;
use App\Modules\Student\Http\Controllers\DirectoryController;
use App\Modules\Student\Http\Controllers\ExportStudentsController;
use App\Modules\Student\Http\Controllers\ModerationController;
use App\Modules\Student\Http\Controllers\StudentController;
use App\Modules\Student\Models\Student;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum', 'abilities:api'])->prefix('api/v1/students')->controller(StudentController::class)->group(function () {
    Route::prefix('moderation')->group(function () {
        Route::get('/', [ModerationController::class, 'index'])->can('moderate', Student::class);
        Route::middleware('can:review,student')->whereNumber('student')->group(function () {
            Route::get('/{student}', 'show')->name('moderation.show');
            Route::get('/{student}/resume', 'resume')->name('moderation.resume');
            Route::get('/{student}/diplomas/{diploma}', 'diploma')->whereUuid('diploma');
            Route::post('/{student}', [ModerationController::class, 'decide']);
        });
    });
    Route::get('/resume.pdf', [DashboardController::class, 'resume'])->can('dashboard', Student::class)->middleware('throttle:10,1');
    Route::get('/dashboard', [DashboardController::class, 'show'])->can('dashboard', Student::class);
    Route::patch('/job-status', [DashboardController::class, 'update'])->can('dashboard', Student::class);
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
