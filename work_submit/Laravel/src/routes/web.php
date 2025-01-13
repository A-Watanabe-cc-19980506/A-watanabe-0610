<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Middleware\IsAdmin;

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => IsAdmin::class, ], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');

  // 商品登録画面
  Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
  Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');

  // 商品一覧画面
  Route::get('/product', [ProductController::class, 'list'])->name('product.list');

  // 商品詳細画面
  Route::get('/product/detail/{productId}', [ProductController::class, 'show'])->name('product.show');
  Route::patch('/product/detail/{productId}', [ProductController::class, 'update'])->name('product.update');
  Route::delete('/product/detail/{productId}', [ProductController::class, 'delete'])->name('product.delete');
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