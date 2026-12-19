<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->whereNumber('product')->name('products.show');

Route::controller(CartController::class)->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/add/{id}', 'add')->whereNumber('id')->name('add');
    Route::patch('/update/{id}', 'update')->whereNumber('id')->name('update');
    Route::delete('/remove/{id}', 'remove')->whereNumber('id')->name('remove');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/checkout.php';
require __DIR__ . '/admin.php';
