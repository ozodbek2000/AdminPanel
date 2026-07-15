<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Публичные GET-запросы — доступны без авторизации
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);

// Защищённые запросы — только с Bearer token через Sanctum
Route::middleware('auth:sanctum')->group(function () {
   Route::post('/categories', [CategoryController::class, 'store']);
   Route::put('/categories/{category}', [CategoryController::class, 'update']);
   Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

   Route::post('/products', [ProductController::class, 'store']);
   Route::put('/products/{product}', [ProductController::class, 'update']);
   Route::delete('/products/{product}', [ProductController::class, 'destroy']);
});
