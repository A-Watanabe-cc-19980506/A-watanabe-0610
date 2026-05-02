<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

// ユーザトップ画面
Route::get('/', [UserController::class, 'index'])->name('user.index');

// 入力画面
Route::get('/register', [RegisterController::class, 'index'])->name('register.index');
// 確認画面
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
// 完了画面
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

// ログイン画面表示
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');

// ログイン処理
Route::post('/login', [AuthController::class, 'login'])->name('login');

// 一般ユーザー用トップ
Route::get('/user/top', function () {
    return view('user_index');
})->name('user.top');
// ログアウト処理
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// 管理者トップ画面
Route::get('/admin/top', [AdminController::class, 'index'])->name('admin.index');

Route::get('/admin/product/add', function() {
    return '';
})->name('admin.product.add');