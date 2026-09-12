<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Authentication Routes (Strict Limits + Exponential Backoff)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->middleware('throttle.auth')->group(function () {
    Route::post('/signup', [RegisterController::class, 'register']);
    Route::post('/login', [LoginController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| API Authenticated Routes (Looser Rate Limits)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'throttle:api-authenticated'])->group(function () {
    Route::get('/user/profile', function (Request $request) {
        return response()->json($request->user());
    });
});
