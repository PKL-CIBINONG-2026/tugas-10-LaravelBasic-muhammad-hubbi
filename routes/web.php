<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReaderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'Login'])->name('login.store');
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/imports', [ImportController::class, 'index'])->name('imports.index');
    Route::post('/imports', [ImportController::class, 'store'])->name('imports.store');
    Route::get('/imports/{import}', [ImportController::class, 'show'])->name('imports.show');
    Route::get('/imports/{import}/status', [ImportController::class, 'status'])->name('imports.status');
    Route::get('/imports/{import}/errors', [ImportController::class, 'errors'])->name('imports.errors');

    Route::middleware('role:READER,EDITOR,ADMIN')->prefix('reader')->name('reader.')->group(function () {
        Route::get('/', [DashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/posts', [ReaderController::class, 'posts'])->name('posts.index');
        Route::get('/posts/{post}', [ReaderController::class, 'show'])->name('posts.show');
        Route::get('/comments', [ReaderController::class, 'comments'])->name('comments.index');
        Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
        Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
        Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
        Route::get('/profile', [ReaderController::class, 'profile'])->name('profile');
        Route::put('/profile', [ReaderController::class, 'updateProfile'])->name('profile.update');
    });

    Route::middleware('role:EDITOR')->group(function () {
        Route::resource('/posts', PostController::class);
    });
    Route::middleware('role:ADMIN')->group(function () {
        Route::resource('/posts', PostController::class);
        Route::resource('/categories', CategoryController::class);
    });
});
