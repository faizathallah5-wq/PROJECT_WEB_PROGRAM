<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Midtrans Notification Webhook (tanpa CSRF protection)
Route::post('/midtrans/notification', [BookingController::class, 'notification'])->name('midtrans.notification');

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});