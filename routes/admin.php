<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;

Route::prefix('admin')->name('admin.')->group(function () {
        Route::middleware('guest')->group(function () {
            Route::get('/login', [LoginController::class, 'show'])->name('login.show');
            Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
        });

        Route::middleware('auth')->group(function () {
            Route::post('/logout', [LoginController::class, 'logout'])
                ->name('logout');

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            Route::resource('articles', ArticleController::class);
            //...
        });
});
