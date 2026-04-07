<?php

use App\Http\Controllers\Api\XenditWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/xendit/callback', [XenditWebhookController::class, 'handleCallback'])->name('xendit.callback');
