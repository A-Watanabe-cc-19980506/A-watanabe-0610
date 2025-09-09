<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;

// ログイン
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// 会員登録フロー（未ログインのみ許可）
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register.show');
    Route::post('/register', [RegisterController::class, 'confirm'])->name('register.confirm');
    Route::post('/register/create', [RegisterController::class, 'create'])->name('register.create');
});

// ユーザートップ（ログイン不要に変更）
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// ログアウト（ログイン済のみ）
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// 登録完了画面（誰でも参照可能）
Route::get('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

// 管理者ルート
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
});