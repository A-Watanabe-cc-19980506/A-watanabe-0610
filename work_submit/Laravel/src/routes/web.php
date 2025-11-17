<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => ['auth', 'can:isAdmin']], function () {
// 管理画面トップ（ダッシュボード）　
Route::get('/', [AdminController::class, 'index'])->name('index');
Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
}); 

// ログイン
Route::get('/login', [LoginController::class, 'login'])->name('login.form');
// ログイン処理
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
// ログアウト処理
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 会員登録関連
Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');

// ユーザー画面トップ（ダッシュボード）
Route::get('/', [UserController::class, 'user'])->name('top');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| ここではWebルートを登録します。
| これらのルートは RouteServiceProvider によって読み込まれます。
|
*/