<?php

use App\Http\Controllers\admin\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NoticeController;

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
Route::group(['middleware' => 'AdminMiddleware', 'prefix' => '/admin', 'as' => 'admin.'], function () {
  // 管理画面トップ
  Route::get('/index', [AdminController::class,'index'])->name('index');
  
  // 商品管理（リソースコントローラー）
  Route::resource('products', ProductController::class);
  
  // お知らせ管理（リソースコントローラー）
  Route::resource('notices', NoticeController::class);
});

// 認証関連ルート
Route::controller(AuthController::class)->group(function () {
  // ログイン
  Route::get('/login', 'showLoginForm')->name('login.form');
  Route::post('/login', 'login')->name('login');
  // ログアウト
  Route::get('/logout', 'logout')->name('logout');
  // 会員登録
  Route::get('/register', 'showRegisterForm')->name('register.form');
  // 確認画面
  Route::match(['get', 'post'], '/confirm', 'showConfirmForm')->name('confirm');
  Route::post('/confirm/decision', 'decision')->name('confirm.decision');
  // 完了画面
  Route::get('/complete', 'showCompleteForm')->name('complete');
});

// TOP画面
Route::get('/', [TopController::class, 'showTopForm'])->name('top');
