<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;

Route::get('/', [TopController::class, 'index'])->name('top');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.list');
Route::get('/product/detail/{product}', [ProductController::class, 'show'])->name('product.detail');
Route::get('/product/category/{category}', [ProductController::class, 'category'])->name('product.category');

Route::prefix('admin')->middleware(['admin'])->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('notifications', NotificationController::class)->except(['show']);
});