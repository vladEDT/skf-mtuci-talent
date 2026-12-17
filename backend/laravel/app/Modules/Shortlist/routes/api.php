<?php

use App\Modules\Shortlist\Http\Controllers\ShortlistController;
use App\Modules\Student\Models\Student;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1/shortlists')->middleware(['api', 'auth:sanctum', 'abilities:api', 'can:viewAny,'.Student::class])->controller(ShortlistController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'create');
    Route::patch('/{shortlist}', 'rename')->can('manage', 'shortlist');
    Route::post('/{shortlist}/students', 'append')->can('manage', 'shortlist');
    Route::delete('/{shortlist}/students/{student}', 'remove')->can('manage', 'shortlist');
    Route::delete('/{shortlist}', 'destroy')->can('manage', 'shortlist');
});
