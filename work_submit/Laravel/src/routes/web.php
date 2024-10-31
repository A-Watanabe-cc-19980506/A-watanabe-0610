<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\TopController;
use App\Http\Controllers\User\FavoriteController;


// 管理画面のルート
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin']], function () {
    // 管理画面トップ
    Route::get('/top', [AdminController::class, 'showAdminTop'])->name('top');
    // 商品登録画面
    Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
    // 商品一覧
    Route::get('/products', [ProductController::class, 'list'])->name('product.list');
    // 商品保存
    Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
    // 商品詳細
    Route::get('/product/{id}', [ProductController::class, 'detail'])->name('product.detail');
    // 商品更新
    Route::post('/product/{id}/update', [ProductController::class, 'update'])->name('product.update');
    // 商品削除
    Route::delete('/product/{id}', [ProductController::class, 'delete'])->name('product.delete');
    // お知らせ作成画面
    Route::get('/notifications/create', [NotificationController::class, 'create'])->name('notification.create');
    // お知らせ一覧
    Route::get('/notifications', [NotificationController::class, 'list'])->name('notification.list');
    // お知らせ保存
    Route::post('/notifications/store', [NotificationController::class, 'store'])->name('notification.store');
    // お知らせ詳細
    Route::get('/notifications/{id}', [NotificationController::class, 'detail'])->name('notification.detail');
    // お知らせ更新
    Route::post('/notifications/{id}/update', [NotificationController::class, 'update'])->name('notification.update');
    // お知らせ削除
    Route::delete('/notifications/{id}', [NotificationController::class, 'delete'])->name('notification.delete');
});


// 認証関連のルート
Route::group(['prefix' => '/auth', 'as' => 'auth.'], function () {
    // ユーザー登録関連
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
    Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
    // 認証関連ルート
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// 一般ユーザー向けのトップ画面
Route::group(['prefix' => '/user', 'as' => 'user.'], function () {
    Route::get('/top', [TopController::class, 'top'])->name('top');
    Route::get('/notifications', [TopController::class, 'notificationList'])->name('notification.list');
    Route::get('/notification/{id}',[TopController::class,'notificationDetail'])->name('notification.detail');
    Route::get('/products', [TopController::class, 'productList'])->name('product.list');
    Route::get('/product/{id}', [TopController::class, 'productDetail'])->name('product.detail');
    Route::get('/categories', [TopController::class, 'categoryList'])->name('category.list');
    Route::get('/category/{id}', [TopController::class, 'categoryDetail'])->name('category.detail');
    Route::post('/favorite/{id}', [FavoriteController::class, 'toggle'])->name('favorite.toggle');
});
