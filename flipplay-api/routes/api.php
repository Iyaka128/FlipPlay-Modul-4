<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CollectionController;
use App\Http\Controllers\Api\MediaController;
use Illuminate\Support\Facades\Route;

// Public authentication endpoints.
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Public media catalog: read-only.
Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{media}', [MediaController::class, 'show']);

// All authenticated users.
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Users can manage only their own personal media collection.
    Route::get('/users/{user}/collection', [CollectionController::class, 'index']);
    Route::post('/users/{user}/collection/{media}', [CollectionController::class, 'store']);
    Route::delete('/users/{user}/collection/{media}', [CollectionController::class, 'destroy']);
});

// Creator Studio: full media CRUD, available only to authenticated creators.
Route::prefix('creator')
    ->middleware(['auth:api', 'role:creator'])
    ->group(function () {
        Route::apiResource('/media', MediaController::class)
            ->parameters(['media' => 'media']);
    });
