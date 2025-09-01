<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

use App\Http\Controllers\Api\ProductApiController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/', [ProductController::class, 'index'])->name('home');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');

Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');


Route::get('/low-stock-product', [ProductApiController::class, 'lowStock']);

