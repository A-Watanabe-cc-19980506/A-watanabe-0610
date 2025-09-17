<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;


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

/*
|--------------------------------------------------------------------------
| 管理画面の機能
|--------------------------------------------------------------------------
*/

// 管理画面
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'admin'], function () {
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');
  // 商品登録
  Route::resource('products', ProductController::class)
    ->parameters(['products' => 'product'])
    ->except(['show']);

  // お知らせ
  Route::resource('notifications', NotificationController::class)
    ->parameters(['notifications' => 'notification'])
    ->except(['show']);

});

// ユーザー画面
Route::get('/', [UserController::class, 'top'])->name('user.top');


/*
|--------------------------------------------------------------------------
| ログイン・ログアウト機能
|--------------------------------------------------------------------------
*/

// ログイン画面の表示
Route::get('/login', [LoginController::class, 'show'])->name('login');
// ログイン認証
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.auth');

// ログアウト画面の表示
Route::get('/logout', function () {
  return view('auth.logout');
})->name('logout.form');

// ログアウト処理
Route::post('/logout', [LoginController::class, 'logout'])->name('logout.exec');



// -----------------------------
// 会員登録機能
// -----------------------------


// 登録フォームの表示
Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
// 確認画面への処理
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');

// 登録完了処理
Route::post('/register/complete', [RegisterController::class, 'store'])->name('register.complete');
