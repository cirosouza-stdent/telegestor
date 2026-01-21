<?php

use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/telegram/webhook', TelegramWebhookController::class)
    ->name('telegram.webhook');

Route::post('/subscriptions', [SubscriptionController::class, 'store'])
    ->name('subscriptions.store');

Route::get('/subscriptions/{subscription}', [SubscriptionController::class, 'show'])
    ->name('subscriptions.show');
