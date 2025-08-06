<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\NotificationController;

//トップ画面
Route::get('/', [HomeController::class, 'home'])->name('home');

//ログイン
Route::get('/login', [LoginController::class, 'loginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// 入力フォーム
Route::get('/register', [RegisterController::class, 'register'])->name('register');

// 確認画面
Route::post('/confirm', [RegisterController::class, 'confirm'])->name('confirm');
// 完了
Route::post('/complete', [RegisterController::class, 'complete'])->name('complete');

//ログアウト
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/logout-re', function () {
  return view('user.logout_re');
})->name('logout.re');

//管理画面
Route::prefix('admin')->middleware(['auth', 'is_admin'])->name('admin.')->group(function () {
  Route::get('/', [AdminController::class, 'index'])->name('index');
  Route::resource('product', AdminProductController::class);
  Route::resource('notification', AdminNotificationController::class);
});

//商品詳細
Route::get('/product/detail/{product}', [ProductController::class, 'show'])->name('product.detail');
//カテゴリ別商品一覧
Route::get('/product/category/{category}', [ProductController::class, 'category'])->name('product.category');

//お知らせ一覧
Route::get('/notification', [NotificationController::class, 'index'])->name('notification.index');
//お知らせ詳細
Route::get('/notification/{id}', [NotificationController::class, 'show'])->name('notification.detail');

//お気に入り登録・解除
Route::middleware(['auth'])->group(function () {
    Route::post('/product/{product}/favorite', [ProductController::class, 'favoriteStore'])->name('favorite.store');
    Route::delete('/product/{product}/favorite', [ProductController::class, 'favoriteDestroy'])->name('favorite.destroy');
});