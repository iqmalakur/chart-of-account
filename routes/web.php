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

Route::resource('/transactions', TransactionController::class);
