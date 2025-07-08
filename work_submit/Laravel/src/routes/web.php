<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\ProductController as FrontProductController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\NotificationController;


//管理画面
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    //トップページ
    Route::get('/', [AdminController::class, 'index'])->name('index');
    //お知らせ管理
    Route::resource('product', AdminProductController::class);
    //更新
    Route::resource('notification', AdminNotificationController::class);
});

// ログイン
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

//ログアウト
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//会員登録
Route::match(['get', 'post'], '/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

// ログイン後のホーム
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/top', [HomeController::class, 'index'])->name('user.top');

//商品詳細
Route::get('/product/{id}', [FrontProductController::class, 'show'])->name('products.show');
//カテゴリ別
Route::get('/category/{id}', [ProductController::class, 'category'])->name('user.product.category');
//お気に入り
Route::middleware('auth')->group(function () {
    // 登録・解除
    Route::match(['post', 'delete'], '/favorite-toggle/{product}', [FavoriteController::class, 'toggle'])->name('favorite.toggle');
    //一覧
    Route::get('/favorites', [FrontProductController::class, 'favoriteList'])->name('products.favorites');
});

//お知らせ
Route::get('/notifications', [NotificationController::class, 'index'])->name('user.notification.list');
Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('user.notification.detail');

