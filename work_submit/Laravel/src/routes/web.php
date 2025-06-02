<?php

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
  Route::get('/index', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product', [ProductController::class, 'showproduct'])->name('product');
  Route::post('/product', [ProductController::class, 'storeproduct'])->name('product.store');
  // 商品一覧画面
  Route::get('/product/list', [ProductController::class, 'showproductlist'])->name('product.list');
  Route::get('/product/detail/{productId}', [ProductController::class, 'product_detail'])->name('product.detail');
  Route::delete('/product/detail/{productId}', [ProductController::class, 'product_delete'])->name('product.destroy');
  Route::put('/product/detail/{productId}', [ProductController::class, 'product_update'])->name('product.update');
  // お知らせ登録
  Route::get('/notice', [NoticeController::class, 'shownotice'])->name('notice');
  Route::post('/notice', [NoticeController::class, 'storenotice'])->name('notice_store');
  // お知らせ一覧
  Route::get('/notice/list', [NoticeController::class, 'shownoticelist'])->name('notice_list');
  Route::get('/notice/detail/{noticeId}', [NoticeController::class, 'notice_detail'])->name('notice_detail');
  Route::delete('/notice/detail/{noticeId}', [NoticeController::class, 'notice_delete'])->name('notice_destroy');
  Route::put('/notice/detail/{noticeId}', [NoticeController::class, 'notice_update'])->name('notice_update');
});

Route::controller(AuthController::class)->group(function () {
  // ログイン画面
  Route::get('/login', 'showLoginForm');
  Route::post('/login', 'login')->name('login');
  // ログアウト
  Route::get('/logout', 'logout');
  // 会員登録画面
  Route::get('/register', 'showRegisterForm')->name('register');
  // 確認画面
  Route::match(['get', 'post'], '/confirm', 'showConfirmForm')->name('confirm');
  Route::post('/confirm/decision', 'decision')->name('confirm.decision');
  // 完了画面
  Route::get('/complete', 'showCompleteForm')->name('complete');
});
// TOP画面
Route::get('/top', [TopController::class, 'showTopForm'])->name('top');




