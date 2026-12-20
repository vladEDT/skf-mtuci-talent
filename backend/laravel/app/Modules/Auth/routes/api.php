<?php

use App\Modules\Auth\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1/auth')->middleware('api')->controller(SessionController::class)->group(function () {
    Route::post('/code', 'send')->middleware('throttle:10,1');
    Route::post('/verify', 'verify')->middleware('throttle:20,1');
    Route::post('/password', 'password')->middleware('throttle:15,1');
    Route::post('/password/code', 'passwordCode')->middleware('throttle:10,1');
    Route::post('/password/reset', 'resetPassword')->middleware('throttle:15,1');
    Route::post('/refresh', 'refresh')->middleware('throttle:60,1');
    Route::middleware(['auth:sanctum', 'abilities:api', 'throttle:10,1,account'])->prefix('account')->group(function () {
        Route::post('/profile', 'staffProfile');
        Route::post('/password', 'accountPassword');
        Route::post('/email/code', 'emailCode');
        Route::post('/email', 'changeEmail')->name('account.email');
    });
    Route::get('/me', 'me')->middleware(['auth:sanctum', 'abilities:api']);
    Route::post('/logout', 'logout')->middleware('throttle:60,1');
});
