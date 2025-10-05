<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Application\AuthController;
use App\Http\Controllers\Application\BabyListController;
use App\Http\Controllers\Application\PostController;

Route::prefix('v1')->group(function () {

    // Public routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);

    // Protected routes
    Route::middleware('auth:api')->group(function () {
        // Auth & Profile Routes
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::put('/update-profile', [AuthController::class, 'updateProfile']);
        Route::post('/update-password', [AuthController::class, 'updatePassword']);

        // Baby List Routes
        Route::get('/babies', [BabyListController::class, 'index']);
        Route::post('/babies', [BabyListController::class, 'store']);
        Route::get('/babies/{id}', [BabyListController::class, 'show']);
        Route::put('/babies/{id}', [BabyListController::class, 'update']);
        Route::delete('/babies/{id}', [BabyListController::class, 'destroy']);

        // Post Routes
        Route::get('/posts', [PostController::class, 'index']);
        Route::post('/posts', [PostController::class, 'store']);
        Route::get('/posts/{id}', [PostController::class, 'show']);
        Route::put('/posts/{id}', [PostController::class, 'update']);
        Route::delete('/posts/{id}', [PostController::class, 'destroy']);
    });
});
