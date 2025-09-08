<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;

// ログイン（※ /login は guest を付けない：認証済みならログアウト画面を出したい仕様のため）
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// 会員登録フロー（未ログインのみ許可）
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register.show');
    // 確認画面へ（あなたのフォームは route('register.confirm') で POST /register を指している想定）
    Route::post('/register', [RegisterController::class, 'confirm'])->name('register.confirm');
    // 本登録（確認画面からの送信先）
    Route::post('/register/create', [RegisterController::class, 'create'])->name('register.create');
});

Route::middleware(['auth'])->group(function () {
    // ユーザーのトップ（旧ダッシュボード）
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ログアウト（重複を避けここに1つだけ定義）
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // 登録完了画面（ログイン後の遷移を想定）
    Route::get('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
}); 