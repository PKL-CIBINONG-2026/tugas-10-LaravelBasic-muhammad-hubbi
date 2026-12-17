<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'Login'])->name('login.store');
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/imports', [ImportController::class, 'index'])->name('imports.index');
    Route::post('/imports', [ImportController::class, 'store'])->name('imports.store');
    Route::get('/imports/{import}', [ImportController::class, 'show'])->name('imports.show');
    Route::get('/imports/{import}/status', [ImportController::class, 'status'])->name('imports.status');
    Route::get('/imports/{import}/errors', [ImportController::class, 'errors'])->name('imports.errors');

    Route::middleware('role:EDITOR')->group(function () {
        Route::resource('/posts', PostController::class);
    });
    Route::middleware('role:ADMIN')->group(function () {
        Route::resource('/posts', PostController::class);
        Route::resource('/categories', CategoryController::class);
    });
});
