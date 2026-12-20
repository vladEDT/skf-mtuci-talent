<?php

use App\Modules\Student\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('moonshine.prefix').'/student-documents')
    ->middleware(['web', 'auth:moonshine'])
    ->controller(StudentController::class)
    ->group(function () {
        Route::get('/{student}/resume', 'resume')->whereNumber('student')->name('admin.student.resume');
        Route::get('/{student}/diplomas/{diploma}', 'diploma')->whereNumber('student')->whereUuid('diploma')->name('admin.student.diploma');
    });
