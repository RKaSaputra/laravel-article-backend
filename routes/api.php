<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\User\ArticleController as UserArticleController;
use App\Http\Controllers\Admin\AuthController as AdminAuth;
use App\Http\Controllers\User\AuthController as UserAuth;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function() {
    Route::prefix('auth')->group(function(){
        Route::post('login', [AdminAuth::class, 'login']);
        Route::post('logout', [AdminAuth::class, 'logout'])->middleware('auth:sanctum');
        
    });
    
    Route::prefix('article')->group(function() {
        Route::middleware('auth:sanctum')->group(function() {
            Route::get('/{id}', [AdminArticleController::class, 'show']);
            Route::post('/', [AdminArticleController::class, 'store']);
            Route::put('/{id}', [AdminArticleController::class, 'update']);
            Route::delete('/{id}', [AdminArticleController::class, 'destroy']);

            Route::post('{articleId}/approve', [AdminArticleController::class, 'approve']);
        });
    });
            
    Route::prefix('categories')->group(function() {
        Route::middleware('auth:sanctum')->group(function() {
            Route::get('/', [CategoryController::class, 'index']);
            Route::get('/{id}', [CategoryController::class, 'show']);
            Route::post('/', [CategoryController::class, 'store']);
            Route::put('/{id}', [CategoryController::class, 'update']);
            Route::delete('/{id}', [CategoryController::class, 'destroy']);
        });
    });
    
    Route::prefix('tags')->group(function() {
        Route::middleware('auth:sanctum')->group(function() {
            Route::get('/', [TagController::class, 'index']);
            Route::get('/{id}', [TagController::class, 'show']);
            Route::post('/', [TagController::class, 'store']);
            Route::put('/{id}', [TagController::class, 'update']);
            Route::delete('/{id}', [TagController::class, 'destroy']);
        });
    });
});

Route::prefix('user')->group(function() {
    Route::prefix('auth')->group(function(){
        Route::post('login', [UserAuth::class, 'login']);
        Route::post('logout', [UserAuth::class, 'logout'])->middleware('auth:sanctum');
        Route::post('register', [UserAuth::class, 'register']);
    });

    Route::prefix('article')->group(function() {
        Route::middleware('auth:sanctum')->group(function() {
            Route::post('{article}/comments', [UserArticleController::class, 'comment']);
            Route::post('{article}/comments/{comment}/replies', [UserArticleController::class, 'reply']);
            Route::post('{article}/like', [UserArticleController::class, 'like']);
        });
    });
});

Route::prefix('article')->group(function() {
    Route::get('/', [UserArticleController::class, 'index']);
    Route::get('/category/{categoryId}', [UserArticleController::class, 'getByCategory']);
    Route::get('/tag/{tagId}', [UserArticleController::class, 'getByTag']);
});



