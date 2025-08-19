<?php

use App\Http\Controllers\notificationController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PhoneVerificationController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/send-test-sms', [notificationController::class, 'sendSmsNotification']);

Route::get('/send-verification', [PhoneVerificationController::class, 'sendVerificationForm']);
Route::post('/send-verification', [PhoneVerificationController::class, 'sendVerification']);

Route::get('/verify-code', [PhoneVerificationController::class, 'VerifyCodeForm'])->name('verify-code');
Route::post('/verify-code', [PhoneVerificationController::class, 'verifyCode']);
         