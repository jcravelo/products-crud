<?php

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/product-types', [ProductTypeController::class, 'index']);

Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
