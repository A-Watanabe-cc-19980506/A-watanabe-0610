<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Member\UserController;

// 管理画面
Route::group([
    'prefix' => 'admin',
    'as' => 'admin.',
    'middleware' => ['admin']
    ], function () {

    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // resourceまとめる
    Route::resource('products', ProductController::class);
    Route::resource('notifications', AdminNotificationController::class);
    });

//トップページ
Route::get('/top', 
[TopController::class, 'top'])->name ('top');

//ログインページ
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
//ログイン処理
Route::post('/login',  [AuthController::class, 'login'])->name('login.submit');
// ログアウト機能
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// 会員登録
//入力画面
Route::get('/registration', [RegistrationController::class, 'showRegister'])->name ('registration');
Route::post('/registration',[RegistrationController::class, 'showRegister']);
//確認画面
Route::post('/confirm', [RegistrationController::class, 'confirm'])->name ('confirm');
//完了画面
Route::post('/complete', [RegistrationController::class, 'complete'])->name ('complete');

Route::middleware('auth')->group(function () {
    //お気に入り一覧
  Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
  // お気に入り登録
  Route::post('/favorites/{product_id}', [FavoriteController::class, 'store'])->name('favorites.store');
  // お気に入り解除
  Route::delete('/favorites/{product_id}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});

// カテゴリ一覧
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
// カテゴリ別商品一覧
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');

// お知らせ一覧
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
// お知らせ詳細
Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('notifications.show');

// 商品一覧
Route::get('/products', [UserController::class, 'index'])->name('product.index');
//商品詳細ページ表示
Route::get('/products/{id}', [UserController::class, 'detail'])->name('products.detail');