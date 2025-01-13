<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\FavoriteController;

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => IsAdmin::class, ], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');

  // 商品登録画面
  Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
  Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');

  // 商品一覧画面
  Route::get('/product', [ProductController::class, 'list'])->name('product.list');
  Route::delete('/product/{productId}', [ProductController::class, 'delete'])->name('product.delete');

  // 商品詳細画面
  Route::get('/product/detail/{productId}', [ProductController::class, 'show'])->name('product.show');
  Route::patch('/product/detail/{productId}', [ProductController::class, 'update'])->name('product.update');

  // 通知登録画面
  Route::get('/notification/add', [NotificationController::class, 'add'])->name('notification.add');
  Route::post('/notification/add', [NotificationController::class, 'store'])->name('notification.store');

  // 通知一覧画面
  Route::get('/notification', [NotificationController::class, 'list'])->name('notification.list');
  Route::delete('/notification/{notificationId}', [NotificationController::class, 'delete'])->name('notification.delete');

  // 通知詳細画面
  Route::get('/notification/detail/{notificationId}', [NotificationController::class, 'show'])->name('notification.show');
  Route::patch('/notification/detail/{notificationId}', [NotificationController::class, 'update'])->name('notification.update');
});

// 認証画面
Route::group(['as' => 'auth.'], function() {
  // ログイン画面
  Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
  Route::post('/login', [AuthController::class, 'login'])->name('login');

  // ログアウト
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
  
  // ユーザー情報入力フォーム
  Route::get('/registration/index', [AuthController::class, 'signup'])->name('signup');

  // ユーザー情報確認画面
  Route::get('/registration/confirm', [AuthController::class, 'showConfirm'])->name('showConfirm');
  Route::post('/registration/confirm', [AuthController::class, 'confirm'])->name('confirm');

  Route::post('/registration/register', [AuthController::class, 'handleConfirmForm'])->name('handleConfirmForm');

  Route::get('/registration/completed', [AuthController::class, 'completed'])->name('completed');
});

// トップページを表示
Route::get('/', [ShopController::class, 'top'])->name('top');

// 商品詳細
Route::get('/product/detail/{productId}', [ShopController::class, 'show'])->name('product.show');
Route::post('/favorite/toggle', [FavoriteController::class, 'toggle'])->middleware('auth');

// カテゴリー商品一覧
Route::get('/product/category/{categoryId}', [ShopController::class, 'categoryList'])->name('product.category.list');

// お知らせ一覧
Route::get('/notification/list', [NotificationController::class, 'listActive'])->name('notification.list');

// お知らせ詳細
Route::get('/notification/detail/{notificationId}', [NotificationController::class, 'showActive'])->name('notification.show');
