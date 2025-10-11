<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AdminController;


Route::get('/', [TopController::class, 'index'])->name('top');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/register/new', [RegisterController::class, 'showRegistrationForm'])->name('register.new');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::prefix('/admin')->middleware(['admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.top');

    Route::get('/product/add', [AdminController::class, 'addProduct'])->name('admin.product.add');
    Route::get('/product/index', [AdminController::class, 'productIndex'])->name('admin.product.index');

    Route::get('/notification/add', [AdminController::class, 'addNotification'])->name('admin.notification.add');
    Route::get('/notification/index', [AdminController::class, 'notificationIndex'])->name('admin.notification.index');
      
});