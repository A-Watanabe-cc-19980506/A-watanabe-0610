<?php

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\notification\NotificationController;
use App\Http\Controllers\admin\product\ProductController;
use App\Http\Controllers\registration\RegisterController;
use App\Http\Controllers\user\FavoriteController;
use App\Http\Controllers\user\LoginController;
use App\Http\Controllers\user\TopController;
use Illuminate\Support\Facades\Route;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin']], function () {
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');
  // 商品登録
  Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
  Route::post('/product/register', [ProductController::class, 'register'])->name('product.register');
  // 商品一覧
  Route::get('/product/list', [ProductController::class, 'list'])->name('product.list');
  // 商品の詳細
  Route::get('/product/detail/{id}', [ProductController::class, 'detail'])->name('product.detail');
  // 商品の削除
  Route::delete('/product/list/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
  // 商品の更新
  Route::put('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');

  // お知らせ登録
  Route::get('/notification/add', [NotificationController::class, 'add'])->name('notification.add');
  Route::post('/notification/register', [NotificationController::class, 'register'])->name('notification.register');
  // お知らせ一覧
  Route::get('/notification/list', [NotificationController::class, 'list'])->name('notification.list');
  // お知らせの削除
  Route::delete('/notification/list/{id}', [NotificationController::class, 'destroy'])->name('notification.destroy');
  // お知らせの詳細
  Route::get('/notification/detail/{id}', [NotificationController::class, 'detail'])->name('notification.detail');
  // お知らせの更新
  Route::put('/notification/update/{id}', [NotificationController::class, 'update'])->name('notification.update');
});

// ログイン画面 
Route::get('/login', [LoginController::class, 'getLogin'])->name('getLogin');
Route::post('/login', [LoginController::class, 'postLogin'])->name('postLogin');
// 登録画面 
Route::get('/register', [RegisterController::class, 'register'])->name('register');
// 確認画面
Route::post('/check', [RegisterController::class, 'check'])->name('check');
// 完了画面
Route::post('/complete', [RegisterController::class, 'complete'])->name('complete');

// 一般ユーザートップ画面
Route::get('/top', [TopController::class, 'top'])->name('top');
// ユーザー画面の商品詳細
Route::get('product/detail/{id}', [TopController::class, 'productDetail'])->name('product.detail');
// カテゴリ画面
Route::get('product/category/{id}', [TopController::class, 'category'])->name('category');
// お知らせ一覧
Route::get('notification', [TopController::class, 'notification'])->name('notification');
// お知らせの詳細
Route::get('notification/detail/{id}', [TopController::class, 'notificationDetail'])->name('notification.detail');


// authグループ
Route::middleware(['auth'])->group(function () {
  // ログアウト
  Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
  // お気に入り追加
  Route::post('/favorites', [FavoriteController::class, 'add'])->name('favorite.add');
  // お気に入り削除
  Route::delete('/favorites/{id}', [FavoriteController::class, 'remove'])->name('favorite.remove');
});
