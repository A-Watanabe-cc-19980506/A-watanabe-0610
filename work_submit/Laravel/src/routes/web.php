<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ConfirmController;
use App\Http\Controllers\CompleteController;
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
  Route::get('/index', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
  Route::post('/product/add_table', 'admin\ProductController@add_table')->name('product.add_table');
  // 商品一覧画面
  Route::get('/product', [ProductController::class, 'list'])->name('product.list');
  Route::get('/product_detail/{productId}', [ProductController::class, 'detail'])->name('product.detail');
  Route::delete('/product_delete/{productId}', [ProductController::class, 'delete'])->name('product.delete');
  Route::put('/product/update/{productId}', [ProductController::class, 'update'])->name('product.update');
  // お知らせ登録
  Route::get('/notice/add', [NoticeController::class, 'add'])->name('notice_add');
  Route::post('/notice/add_table', [NoticeController::class, 'add_table'])->name('notice_add_table');
  // お知らせ一覧
  Route::get('/notice', [NoticeController::class, 'list'])->name('notice_list');
  Route::get('/notice_detail/{productId}', [NoticeController::class, 'detail'])->name('notice_detail');
  Route::delete('/notice/{productId}', [NoticeController::class, 'delete'])->name('notice_delete');
  Route::put('/notice_update/{productId}', [NoticeController::class, 'update'])->name('notice_update');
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




