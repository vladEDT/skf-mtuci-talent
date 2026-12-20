<?php

use App\Modules\Vacancy\Http\Controllers\ApplicationController;
use App\Modules\Vacancy\Http\Controllers\VacancyController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1/vacancies')->middleware(['api', 'auth:sanctum', 'abilities:api'])->controller(VacancyController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/{id}/candidates', 'candidates')->whereNumber('id');
    Route::get('/applications/mine', [ApplicationController::class, 'mine']);
    Route::patch('/{id}/applications/{application}', [ApplicationController::class, 'update'])->whereNumber(['id', 'application']);
    Route::get('/{id}/applications', [ApplicationController::class, 'index'])->whereNumber('id');
    Route::post('/{id}/applications', [ApplicationController::class, 'store'])->whereNumber('id')->middleware('throttle:30,1');
    Route::post('/', 'store');
    Route::put('/{id}', 'update')->whereNumber('id');
    Route::delete('/{id}', 'destroy')->whereNumber('id');
});
