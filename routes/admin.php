<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('articles', ArticleController::class);

    Route::get('/login', [LoginController::class, 'create'])->name('login.create');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
