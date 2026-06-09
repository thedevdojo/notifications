<?php

use Devdojo\Notifications\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('notification/read/{id}', [NotificationController::class, 'delete'])->name('wave.notification.read');
});
