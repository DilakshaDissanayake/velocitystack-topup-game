<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlayerVerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/games/{slug}', [PageController::class, 'game'])->name('games.show');
Route::post('/games/{slug}/verify', [PlayerVerificationController::class, 'verify'])->name('games.verify');
Route::delete('/games/{slug}/verify', [PlayerVerificationController::class, 'clear'])->name('games.verify.clear');

Route::get('/order/{game}/{product}', [PageController::class, 'order'])->name('orders.create');
Route::post('/order/{game}/{product}', [PageController::class, 'storeOrder'])->name('orders.store');
Route::get('/order/{id}/status', [PageController::class, 'status'])->name('orders.status');
Route::get('/order/{id}/status.json', [PageController::class, 'statusJson'])->name('orders.status.json');

Route::get('/payments/{order}/checkout', [PaymentController::class, 'redirect'])->name('payments.checkout');
Route::post('/payments/payhere/notify', [PaymentController::class, 'webhook'])->name('payments.webhook');
Route::get('/payments/payhere/return', [PaymentController::class, 'returnUrl'])->name('payments.return');
Route::post('/payments/{orderNumber}/demo', [PaymentController::class, 'demoPay'])->name('payments.demo');

Route::get('/wallet', [PageController::class, 'wallet'])->name('wallet');
Route::get('/leaderboard', [PageController::class, 'leaderboard'])->name('leaderboard');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
