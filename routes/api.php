<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\WebhooksController;

/*
|--------------------------------------------------------------------------
| API маршруты (минимальный набор)
|--------------------------------------------------------------------------
| В реальном проекте сюда добавятся middleware, auth, throttling и т.п.
*/

Route::post('/orders', [OrdersController::class, 'store']);
Route::post('/orders/{order}/payments', [PaymentsController::class, 'store']);
Route::get('/payments/{payment}', [PaymentsController::class, 'show']);
Route::post('/payments/{payment}/capture', [PaymentsController::class, 'capture']);
Route::post('/payments/{payment}/cancel', [PaymentsController::class, 'cancel']);
Route::post('/webhooks/stripe', [WebhooksController::class, 'handleStripe']);
