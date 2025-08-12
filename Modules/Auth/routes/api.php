<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\AuthController;
use Modules\Auth\Http\Controllers\VerificationController;

Route::middleware([])->prefix('v1')->group(function () {
    Route::post('check-user', [AuthController::class, 'checkUser'])->middleware('throttle:check-user')->name('check-user');
    Route::post('send-verification-code', [VerificationController::class, 'sendVerificationCode'])->middleware('throttle:verification')->name('send-verification-code');
});
