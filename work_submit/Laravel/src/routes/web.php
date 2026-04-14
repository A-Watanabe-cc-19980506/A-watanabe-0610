<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\NotificationController as UserNotificationController;

// 管理画面用
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\admin\NotificationController;


// =====================
// 管理画面
// =====================
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');

  // 商品一覧
  Route::get('/product', [AdminProductController::class, 'index'])->name('product.index');

  // 商品登録画面
  Route::get('/product/add', [AdminProductController::class, 'add'])->name('product.add');

  // 商品登録処理
  Route::post('/product/store', [AdminProductController::class, 'store'])->name('product.store');

  // 削除機能
  Route::post('/product/delete/{id}', [AdminProductController::class, 'destroy'])->name('product.delete');

  // 編集画面
  Route::get('/product/edit/{id}', [AdminProductController::class, 'edit'])->name('product.edit');

  // 更新処理
  Route::post('/product/update/{id}', [AdminProductController::class, 'update'])->name('product.update');

  // お知らせ
  Route::resource('notifications', NotificationController::class);
});


// =====================
// ユーザー画面
// =====================
Route::get('/', [ProductController::class, 'index'])->name('top');

// 商品詳細
Route::get('/products/{id}', [ProductController::class, 'show'])->name('product.show');

// カテゴリ別商品一覧
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('category.show');

// お知らせ
Route::get('/notifications', [UserNotificationController::class, 'index'])->name('notification.index');
Route::get('/notifications/{id}', [UserNotificationController::class, 'show'])->name('notification.show');

// お気に入り（ログイン必須）
Route::middleware('auth')->group(function () {
  Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorite.index');
  Route::post('/favorites', [FavoriteController::class, 'store'])->name('favorite.store');
  Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy'])->name('favorite.destroy');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// =====================
// 会員登録
// =====================
Route::get('/register', [RegisterController::class, 'index'])->name('register');

Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');

Route::post('/register/complete', [RegisterController::class, 'store'])->name('register.store');
Route::get('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
