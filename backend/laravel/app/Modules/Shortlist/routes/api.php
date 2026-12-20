<?php

use App\Modules\Shortlist\Http\Controllers\ShareController;
use App\Modules\Shortlist\Http\Controllers\ShortlistController;
use App\Modules\Student\Models\Student;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1/shortlists')->middleware(['api', 'auth:sanctum', 'abilities:api', 'can:viewAny,'.Student::class])->controller(ShortlistController::class)->group(function () {
    Route::get('/recipients', [ShareController::class, 'recipients']);
    Route::post('/{shortlist}/share', [ShareController::class, 'send'])->can('manage', 'shortlist')->middleware('throttle:20,1,share');
    Route::get('/shared/{id}', [ShareController::class, 'show'])->whereNumber('id');
    Route::post('/shared/{id}/copy', [ShareController::class, 'copy'])->whereNumber('id');
    Route::get('/', 'index');
    Route::post('/', 'create');
    Route::patch('/{shortlist}', 'rename')->can('manage', 'shortlist');
    Route::post('/{shortlist}/students', 'append')->can('manage', 'shortlist');
    Route::delete('/{shortlist}/students/{student}', 'remove')->can('manage', 'shortlist');
    Route::delete('/{shortlist}', 'destroy')->can('manage', 'shortlist');
});
