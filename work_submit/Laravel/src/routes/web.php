<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;

// 管理画面用
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController as AdminProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =====================
// 管理画面
// =====================
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');

  // 商品登録
  Route::get('/product/add', [AdminProductController::class, 'add'])
    ->name('product.add');
});


// =====================
// ユーザー画面
// =====================

// トップ画面
Route::get('/', [ProductController::class, 'index'])->name('top');

// ログイン画面（表示）
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// ログイン処理
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// ログアウト処理
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 会員登録
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'store'])->name('register.store');

// 登録完了画面
Route::get('/register/complete', [RegisterController::class, 'complete'])
  ->name('register.complete');

// 会員登録（戻る用：POST）
Route::post('/register', [RegisterController::class, 'index'])
  ->name('register.back');
