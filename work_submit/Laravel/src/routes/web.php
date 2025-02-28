<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController; // ✅ 追加
use App\Http\Controllers\Admin\ProductController; // ✅ 追加
use App\Http\Controllers\FavoriteController; // ✅ 追加

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => 'auth'], function () {
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->middleware('auth');
  // 商品登録画面
  Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
  Route::post('/product/add', [ProductController::class, 'store'])->name('product.product');
  Route::post('/product/add', [ProductController::class, 'store'])->name('product.store');
  Route::delete('/product/delete/{product}', [ProductController::class, 'destroy'])->name('product.destroy');
  Route::get('/product/delete/{product}', [ProductController::class, 'destroy'])->name('product.destroy');
  Route::get('/product/product', [ProductController::class, 'product'])->name('product.product');
  Route::get('/product/detail/{id}', [ProductController::class, 'productDetail'])->name('product.detail');
  Route::put('/product/detail/{id}', [ProductController::class, 'productUpdate'])->name('product.update');
  Route::post('/product/product', [ProductController::class, 'store'])->name('product.product');


  Route::get('/product/notification/add', [ProductController::class, 'createNotification'])->name('product.notification.add'); //←お知らせを登録画面を表示するルート
  Route::post('/product/notification/store', [ProductController::class, 'Storenotification'])->name('product.notification.store'); //←お知らせを登録するルート
  Route::get('/product/notification/index', [ProductController::class, 'notification'])->name('product.notification.index');
  Route::get('/product/notification/detail/{id}', [ProductController::class, 'notificationDetail'])->name('product.notification.detail'); //お知らせ詳細画面の表示
  Route::put('/product/notification/detail/{id}', [ProductController::class, 'notificationUpdate'])->name('product.notification.update'); //お知らせ詳細画面の表示
  // 正しいルート定義
  Route::delete('notification/delete/{notification}', [ProductController::class, 'destroyNotification'])->name('notification.destroy');

  Route::get('/notification/delete/{notification}', [ProductController::class, 'destroyNotification'])->name('notification.destroy');

  // 管理者ログイン画面 
});

// ユーザー用ログイン画面
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');

// ログイン処理（POST）
Route::post('login', [AuthController::class, 'login']);

// ログイン後のリダイレクト先
Route::get('/index', function () {
  return view('/index');
})->middleware('auth');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'registerConfirm'])->name('register_confirm');
Route::post('/register_confirm', [AuthController::class, 'registerConfirm'])->name('register_confirm');
Route::post('/register_complete', [AuthController::class, 'registerComplete'])->name('register_complete');
Route::get('/register_complete', [AuthController::class, 'showRegisterComplete'])->name('register_complete');

Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
Route::get('/index', [AuthController::class, 'index'])->name('index');
Route::get('/information', [ProductController::class, 'information'])->name('information');

Route::get('/product/productinfo/{id}', [ProductController::class, 'ProductInfo'])->name('productinfo');
Route::post('product/productinfo/{id}/favorite', [FavoriteController::class, 'store'])->name('favorite.store');
Route::delete('product/productinfo/{id}/favorite', [FavoriteController::class, 'destroy'])->name('favorite.destroy');

Route::get('/category/fashion', [ProductController::class, 'fashion'])->name('category.fashion');
Route::get('/category/hobby', [ProductController::class, 'hobby'])->name('category.hobby');
Route::get('/category/book', [ProductController::class, 'book'])->name('category.books');


