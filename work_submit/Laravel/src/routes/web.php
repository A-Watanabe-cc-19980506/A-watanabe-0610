<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ConfirmController;
use App\Http\Controllers\CompleteController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\admin\ProductController;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function () {
  // 管理画面トップ
  Route::get('/index', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
  Route::post('/product/add_table','admin\ProductController@add_table')->name('product.add_table');
  // 商品一覧画面
  Route::get('/product', [ProductController::class, 'list'])->name('product.list');
  // お知らせ登録
  Route::get('/notice/add','admin\noticeController@add')->name('notice.add');
  // お知らせ一覧
  Route::get('/notice','admin\noticeController@list')->name('notice.list');
});

// ログイン画面
Route::get('/login', [LoginController::class, 'showLoginForm']);
Route::post('/login', [LoginController::class, 'login'])->name('login');
// ログアウト
Route::get('/logout', [LoginController::class, 'logout']);
// 会員登録画面
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
// 確認画面
Route::match(['get', 'post'], '/confirm', [ConfirmController::class, 'showConfirmForm'])->name('confirm');
Route::post('/confirm/decision', [ConfirmController::class, 'decision'])->name('confirm.decision');
// 完了画面
Route::get('/complete', [CompleteController::class, 'showCompleteForm'])->name('complete');
// TOP画面
Route::get('/top', [TopController::class, 'showTopForm'])->name('top');




