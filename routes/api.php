<?php

use App\Http\Controllers\Admin\AuthController as AdminAuth;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\User\AuthController as UserAuth;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function() {
    Route::prefix('auth')->group(function(){
        Route::post('login', [AdminAuth::class, 'login']);
        Route::post('logout', [AdminAuth::class, 'logout'])->middleware('auth:sanctum');
    });

    Route::prefix('article')->group(function() {
        Route::middleware('auth:sanctum')->group(function() {
            Route::get('/{id}', [ArticleController::class, 'show']);
            Route::post('/', [ArticleController::class, 'store']);
            Route::put('/{id}', [ArticleController::class, 'update']);
            Route::delete('/{id}', [ArticleController::class, 'destroy']);
        });
    });
});

Route::prefix('user')->group(function() {
    Route::prefix('auth')->group(function(){
        Route::post('login', [UserAuth::class, 'login']);
        Route::post('logout', [UserAuth::class, 'logout'])->middleware('auth:sanctum');
        Route::post('register', [UserAuth::class, 'register']);
    });
});

Route::prefix('article')->group(function() {
    Route::get('/', [ArticleController::class, 'index']);
});



