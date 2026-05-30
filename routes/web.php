<?php

use App\Http\Controllers\WhatsAppTesterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WhatsAppTesterController::class, 'index'])->name('tester.index');

Route::prefix('api')->group(function () {
    Route::get('/templates',         [WhatsAppTesterController::class, 'templates']);
    Route::post('/text-message',     [WhatsAppTesterController::class, 'textMessage']);
    Route::post('/otp-message',      [WhatsAppTesterController::class, 'otpMessage']);
    Route::post('/test-message',     [WhatsAppTesterController::class, 'testMessage']);
    Route::post('/register-webhook', [WhatsAppTesterController::class, 'registerWebhook']);
    Route::post('/check-webhook',    [WhatsAppTesterController::class, 'checkWebhook']);
    Route::post('/upload-document',  [WhatsAppTesterController::class, 'uploadDocument']);
});
