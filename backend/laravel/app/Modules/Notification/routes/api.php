<?php

use App\Modules\Notification\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1/notifications')->middleware(['api', 'auth:sanctum', 'abilities:api'])->controller(NotificationController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/subscribe', 'subscribe')->middleware('throttle:60,1,reverb');
    Route::post('/read', 'readAll');
    Route::post('/{id}/read', 'read')->whereNumber('id');
});
