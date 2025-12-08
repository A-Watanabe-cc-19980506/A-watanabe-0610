<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\NotificationController;

//管理画面
Route::prefix('admin')
   ->name('admin.')
   ->middleware(['auth', 'can:isAdmin'])
   ->group(function () {

      // 管理画面トップ
      Route::get('/', [AdminController::class, 'index'])->name('index');
      // 商品管理
      Route::resource('products', AdminProductController::class);
      // お知らせ管理
      Route::resource('notifications', AdminNotificationController::class);
   });

// ログイン
Route::get('/login', [LoginController::class, 'login'])->name('login.form');
// ログイン処理
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
// ログアウト処理
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 会員登録関連
Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');

// ユーザー画面トップ（ダッシュボード）
Route::get('/', [UserController::class, 'user'])->name('top');

// 商品一覧
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
// 商品詳細
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// カテゴリ一覧
Route::get('/categories', [CategoryController::class, 'index'])->name('category.list');
// カテゴリーの商品一覧
Route::get('/categories/{categoryId}/products', [CategoryController::class, 'category'])->name('categories.products');

// お気に入り一覧
Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
// お気に入り登録/解除
Route::middleware('auth')->group(function () {
   Route::post('/products/{product}/favorite', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
});

// お知らせ一覧
Route::get('/notifications', [NotificationController::class, 'notification'])->name('notification.list');
// お知らせ詳細
Route::get('/notifications/{notification}', [NotificationController::class, 'detail'])->name('notification.detail');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| ここではWebルートを登録します。
| これらのルートは RouteServiceProvider によって読み込まれます。
|
*/