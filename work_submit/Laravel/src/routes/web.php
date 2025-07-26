<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\NotificationController;

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class)->names('admin.products');
    Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('admin.products.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', [UserController::class, 'dashboard'])->name('user.dashboard');
});

Route::get('/register', [RegisterController::class, 'showForm'])->name('register.form');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/notifications/create', [NotificationController::class, 'create'])->name('admin.notification.create');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('admin.notification.index');
});
