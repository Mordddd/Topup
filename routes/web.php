<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\PaymentController;

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Game detail page
Route::get('/game/{slug}', [GameController::class, 'show'])->name('game.show');
Route::post('/game/check-id', [GameController::class, 'checkId'])->name('game.check-id');

// Payment routes
Route::post('/payment/create-order', [PaymentController::class, 'createOrder'])->name('payment.create');
Route::get('/payment/checkout/{order}', [PaymentController::class, 'checkout'])->name('payment.checkout');
Route::get('/payment/status/{order}', [PaymentController::class, 'checkStatus'])->name('payment.status');
Route::get('/payment/success/{order}', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/confirm/{order}', [PaymentController::class, 'confirmPayment'])->name('payment.confirm');

// Demo Routes (For Admin View)
Route::view('/demo/payment-failed', 'payment.failed')->name('demo.payment-failed');

// API Routes
Route::get('/api/search/autocomplete', [SearchController::class, 'autocomplete'])->name('api.search.autocomplete');
