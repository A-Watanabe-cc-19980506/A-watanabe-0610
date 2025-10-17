<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;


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
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin']], function () {
    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');
    // 商品リソースコントローラー
    Route::resource('products', ProductController::class);
    // お知らせリソースコントローラー
    Route::resource('notifications', NotificationController::class);
});

// 一般ユーザー画面
Route::group(['as' => 'user.'], function () {
    // 一般ユーザー画面トップ
    Route::get('/', [UserController::class, 'index'])->name('index');
});

/*
|==========================================================================
| 会員登録・認証
|==========================================================================
*/
// 会員登録画面表示
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register.form');
// 確認処理・確認画面表示
Route::post('/register/comfirm', [RegisterController::class, 'postConfirm'])->name('register.confirm');
// 会員登録処理・完了画面表示
Route::post('/register/complete', [RegisterController::class, 'register'])->name('register.complete');

// ログイン画面表示
Route::get('/login', [LoginController::class, 'showLogin'])->name('login.form');
// ログイン処理
Route::post('/login', [LoginController::class, 'login'])->name('login');
// ログアウト処理
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
