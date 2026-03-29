<?php

use Illuminate\Support\Facades\Route;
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

// 管理画面
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'can:isAdmin'])
    ->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::resource('products', AdminProductController::class);
        Route::resource('notifications', AdminNotificationController::class);
    });

// ログイン
Route::get('/login', [LoginController::class, 'login'])->name('login.form');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 会員登録
Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');

// トップ
Route::get('/', [UserController::class, 'index'])->name('top');

// 商品
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// ★ カテゴリ一覧（←これを追加）
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// カテゴリ別商品一覧
Route::get('/categories/{categoryId}/products', [CategoryController::class, 'category'])->name('categories.products');

// お気に入り
Route::middleware('auth')->group(function () {
    Route::post('/products/{product}/favorite', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
});

// お知らせ
Route::get('/notifications', [NotificationController::class, 'notification'])->name('notification.list');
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