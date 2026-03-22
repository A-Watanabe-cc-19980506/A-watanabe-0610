<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;

// 管理画面
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        // 管理画面トップ
        Route::get('/', [AdminController::class, 'index'])->name('index');

        // 商品管理
        Route::resource('products', ProductController::class);

        // お知らせ管理
        Route::resource('notifications', NotificationController::class);
    });

// ログイン
Route::get('/login', [LoginController::class, 'login'])->name('login.form');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 会員登録関連
Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');

// ユーザー画面トップ
Route::get('/', [UserController::class, 'index'])->name('top');