<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\User\UserNotificationController;
use App\Http\Controllers\User\UserProductController;
use App\Http\Controllers\User\FavoriteController;


// 管理画面のルート
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin']], function () {
    // 管理画面トップ
    Route::get('/top', [AdminController::class, 'top'])->name('top');
    // 商品登録画面
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    // 商品一覧
    Route::get('/product/list', [ProductController::class, 'list'])->name('product.list');
    // 商品保存
    Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
    // 商品詳細
    Route::get('/product/{id}', [ProductController::class, 'detail'])->name('product.detail');
    // 商品更新
    Route::post('/product/{id}/update', [ProductController::class, 'update'])->name('product.update');
    // 商品削除
    Route::delete('/product/{id}', [ProductController::class, 'delete'])->name('product.delete');
    // お知らせ作成画面
    Route::get('/notification/create', [NotificationController::class, 'create'])->name('notification.create');
    // お知らせ一覧
    Route::get('/notification/list', [NotificationController::class, 'list'])->name('notification.list');
    // お知らせ保存
    Route::post('/notification/store', [NotificationController::class, 'store'])->name('notification.store');
    // お知らせ詳細
    Route::get('/notification/{id}', [NotificationController::class, 'detail'])->name('notification.detail');
    // お知らせ更新
    Route::post('/notification/{id}/update', [NotificationController::class, 'update'])->name('notification.update');
    // お知らせ削除
    Route::delete('/notification/{id}', [NotificationController::class, 'delete'])->name('notification.delete');
});


// 認証関連のルート
Route::group(['prefix' => '/auth', 'as' => 'auth.'], function () {
    // ユーザー登録関連
    Route::get('/register', [RegisterController::class, 'register'])->name('register');
    Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
    Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
    // 認証関連ルート
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// 一般ユーザー向けのトップ画面
Route::group(['prefix' => '/user', 'as' => 'user.'], function () {
    // 一般ユーザートップ
    Route::get('/top', [UserController::class, 'top'])->name('top');
    // 一般ユーザー商品
    Route::get('/product/list', [UserProductController::class, 'list'])->name('product.list');
    Route::get('/product/{id}', [UserProductController::class, 'detail'])->name('product.detail');
    // 一般ユーザーお知らせ
    Route::get('/notification/list', [UserNotificationController::class, 'list'])->name('notification.list');
    Route::get('/notification/{id}',[UserNotificationController::class,'detail'])->name('notification.detail');
    // 一般ユーザーカテゴリ
    Route::get('/category/list', [CategoryController::class, 'list'])->name('category.list');
    Route::get('/category/{id}', [CategoryController::class, 'detail'])->name('category.detail');
    // 一般ユーザーお気に入り
    Route::post('/favorite/{id}', [FavoriteController::class, 'toggle'])->name('favorite.toggle');
});
