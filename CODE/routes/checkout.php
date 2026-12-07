<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Add to the end of routes/web.php:   require __DIR__ . '/checkout.php';

Route::controller(CheckoutController::class)->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::post('/coupon', 'applyCoupon')->middleware('throttle:20,1')->name('coupon.apply');
    Route::delete('/coupon', 'removeCoupon')->name('coupon.remove');
    Route::get('/payment/{order:order_number}', 'payment')->name('payment');
    Route::post('/payment/{order:order_number}', 'pay')->name('pay');
});

Route::controller(OrderController::class)->prefix('orders')->name('orders.')->group(function () {
    // Guest lookup must be registered before the {order} wildcard.
    Route::get('/lookup', 'lookupForm')->name('lookup.form');
    Route::post('/lookup', 'lookup')->middleware('throttle:10,1')->name('lookup');
    Route::get('/confirmation/{order:order_number}', 'show')->name('confirmation');

    Route::middleware('auth')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{order:order_number}', 'show')->name('show');
    });
});
