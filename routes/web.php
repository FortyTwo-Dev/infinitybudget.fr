<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('incomes', function () {
    return Inertia::render('app/Income');
})->middleware(['auth', 'verified'])->name('incomes');

Route::get('purchases', function () {
    return Inertia::render('app/Purchase');
})->middleware(['auth', 'verified'])->name('purchases');

Route::get('purchases', function () {
    return Inertia::render('app/Purchase');
})->middleware(['auth', 'verified'])->name('purchases');

Route::get('subscriptions', function () {
    return Inertia::render('app/Subscription');
})->middleware(['auth', 'verified'])->name('subscriptions');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
