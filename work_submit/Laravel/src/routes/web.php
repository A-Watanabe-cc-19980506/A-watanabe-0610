<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\NotificationController;

Route::get('/', [ProductController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');

Route::get('/user', [UserController::class, 'index'])->name('user.dashboard');
Route::get('/user/index', [UserController::class, 'index'])->name('user.index');

Route::get('/admin', [AdminController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.dashboard');
Route::get('/admin/index', [AdminController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.index');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/product', [ProductController::class, 'adminIndex'])->name('admin.product.index');
    Route::get('/admin/product/add', [ProductController::class, 'create'])->name('admin.product.add');

    Route::get('/admin/notification', [NotificationController::class, 'index'])->name('admin.notification.index');
    Route::get('/admin/notification/add', [NotificationController::class, 'create'])->name('admin.notification.add');
});