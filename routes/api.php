<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Public reads
Route::get('events', [EventController::class, 'index']);
Route::get('events/{event}', [EventController::class, 'show']);

// Writes need a Sanctum token; create and delete are rate limited.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('events', [EventController::class, 'store'])->middleware('throttle:60,1');
    Route::match(['put', 'patch'], 'events/{event}', [EventController::class, 'update']);
    Route::delete('events/{event}', [EventController::class, 'destroy'])->middleware('throttle:60,1');
});
