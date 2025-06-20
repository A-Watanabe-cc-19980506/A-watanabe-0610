<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\ProductController as FrontProductController;

//管理画面
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    //トップページ
    Route::get('/', [AdminController::class, 'index'])->name('index');
    //お知らせ管理
    Route::resource('product', AdminProductController::class);
    //更新
    Route::resource('notification', NotificationController::class);
});

// ログイン
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

//ログアウト
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//会員登録
Route::match(['get', 'post'], '/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

// ログイン後のホーム
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/product/{id}', [FrontProductController::class, 'show'])->name('products.show');

