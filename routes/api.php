<?php

use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\AuthController as AdminAuth;
use App\Http\Controllers\User\AuthController as UserAuth;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function() {
    Route::prefix('auth')->group(function(){
        Route::post('login', [AdminAuth::class, 'login']);
        Route::post('logout', [AdminAuth::class, 'logout'])->middleware('auth:sanctum');
    });
});

Route::prefix('user')->group(function() {
    Route::prefix('auth')->group(function(){
        Route::post('login', [UserAuth::class, 'login']);
        Route::post('logout', [UserAuth::class, 'logout'])->middleware('auth:sanctum');
        Route::post('register', [UserAuth::class, 'register']);
    });
});




