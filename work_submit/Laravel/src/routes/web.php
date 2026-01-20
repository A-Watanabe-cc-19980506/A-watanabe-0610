<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\User\ProductsController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\FavoriteController;


// お気に入り（ログイン時のみ）
Route::post('/favorites/{product}', [FavoriteController::class, 'toggle'])
    ->middleware('auth')
    ->name('favorites.toggle');

//登録
Route::get('/register', [RegisterController::class, 'showForm'])
  ->name('register.index');

Route::post('/register/confirm', [RegisterController::class, 'confirm'])
  ->name('register.confirm');

Route::post('/register/complete', [RegisterController::class, 'store'])
  ->name('register.store');



//ログイン
Route::get('/login', [AuthController::class, 'showLoginForm'])
  ->name('login');

Route::post('/login', [AuthController::class, 'login'])
  ->name('login.post');



//ログアウト
Route::post('/logout', [AuthController::class, 'logout'])
  ->name('logout');


// 管理画面
Route::middleware('admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // 管理トップ
        Route::get('/', [AdminController::class, 'index'])
            ->name('index');

        // 商品管理
        Route::resource('products', ProductController::class)
            ->only(['index', 'create', 'store', 'show','update','destroy']);

        // お知らせ管理
        Route::resource('notifications', NotificationController::class)
            ->only(['index', 'create', 'store', 'show', 'update', 'destroy']);
    });


// 一般ユーザー画面
Route::get('/', [HomeController::class, 'index'])
    ->name('home.index');

// 商品一覧
Route::get('/home/products/{product}', [ProductsController::class, 'show'])
    ->name('home.products.show');

// お気に入り
Route::prefix('home/notifications')->group(function () {

    // 一覧
    Route::get('/list', [HomeController::class, 'list'])
        ->name('home.notifications.list');

    // 詳細
    Route::get('/{notification}', [HomeController::class, 'detail'])
        ->name('home.notifications.detail');
});

// カテゴリ
Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/{category}', [CategoryController::class, 'show'])->name('show');
});