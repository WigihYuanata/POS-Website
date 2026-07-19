<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Pos\CashierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/language', [LanguageController::class, 'switchLanguage'])->name('language.switch');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('customers', \App\Http\Controllers\CustomerController::class);

    Route::delete('/transactions/history', [TransactionController::class, 'destroyHistory'])->name('transactions.destroyHistory');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    Route::get('/pos', [CashierController::class, 'index'])->name('pos.index');
    Route::post('/checkout', [CashierController::class, 'checkout'])->name('pos.checkout');
    Route::get('/receipt/{id}', [CashierController::class, 'receipt'])->name('pos.receipt');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
