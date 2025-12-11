<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;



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


//管理画面
Route::middleware('admin')
  ->prefix('admin')
  ->name('admin.')
  ->group(function () {

    //管理トップ
    Route::get('/', [AdminController::class, 'index'])
      ->name('index');

    //商品登録
    Route::get('/product/add', [ProductController::class, 'add'])
      ->name('product.add');

    Route::get('/product/index', [ProductController::class, 'index'])
      ->name('product.index');

    Route::get('/notification/add', [NotificationController::class, 'add'])
      ->name('notification.add');

    //お知らせ一覧画面
    Route::get('/notification/index', [NotificationController::class, 'index'])
      ->name('notification.index');
  });

//一般ユーザー画面
Route::get('/', [HomeController::class, 'index'])->name('home.index');
