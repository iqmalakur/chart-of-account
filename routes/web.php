<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MasterCoaController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::resource('/categories', CategoryController::class);

Route::resource('/mastercoas', MasterCoaController::class);

Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
Route::get('/transaction/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
