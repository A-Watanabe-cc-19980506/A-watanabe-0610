<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\admin\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// 管理画面
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'isAdmin'], function () {
    // 管理画面トップ
    Route::get('/', [App\Http\Controllers\admin\AdminController::class, 'index'])->name('index');

    // 商品登録画面
    Route::get('/product/add', [App\Http\Controllers\admin\ProductController::class, 'add'])->name('product.add');
});

// ログイン処理
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// ログイン画面
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');

// 会員登録入力画面
Route::get('/register', [RegisterController::class, 'showForm'])->name('register.show');

// 会員登録確認画面（POSTで受け取る）
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');

// 入力画面へ戻る（POST）
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');

// 会員登録完了画面（POSTで受け取る）
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

// 一般ユーザーのトップ画面
Route::get('/', [UserController::class, 'index'])->name('top');

// ログアウト処理
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');