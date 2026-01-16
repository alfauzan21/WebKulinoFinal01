<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/games', [GameController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/news', [NewsController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
Route::post('/wallet/connect', [WalletController::class, 'connect']);