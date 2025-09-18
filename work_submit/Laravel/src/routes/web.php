<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NoticeController;

// ログイン
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// 会員登録フロー（未ログインのみ）
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register.show');
    Route::post('/register', [RegisterController::class, 'confirm'])->name('register.confirm');
    // 確認→完了（登録処理＋完了画面表示）
    Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
    // 確認→戻る（old入力を戻す：パスワードはクリア）
    Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');
});

// ユーザートップ（未ログインでもOK）
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// ログアウト（ログイン済のみ）
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// 管理者
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // 商品（詳細は編集に統合）
    Route::resource('products', ProductController::class)->except(['show']);

    // お知らせ（詳細は編集に統合）
    Route::resource('notices', NoticeController::class);
});
