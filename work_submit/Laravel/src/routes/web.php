<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;
use GuzzleHttp\Middleware;
use Illuminate\Notifications\Notification;

// 管理画面
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function(){
  Route::get('/', [AdminController::class, 'index'])->name('index');
});

Route::prefix('admin/product')->name('admin.')->middleware(['auth', 'admin'])->group(function(){
   // 商品登録一覧
   Route::get('/index', [ProductController::class,'index'])->name('product.index');
   // 商品登録画面表示
   Route::get('/create', [ProductController::class,'create'])->name('product.create');
   // 商品登録
   Route::post('/store', [ProductController::class,'store'])->name('product.store');
   // 商品詳細表示
   Route::get('/show/{product}', [ProductController::class,'show'])->name('product.show');
   // 商品詳細更新
   Route::put('/update/{product}', [ProductController::class,'update'])->name('product.update');
   // 商品詳細削除
   Route::delete('/destroy/{product}', [ProductController::class,'destroy'])->name('product.destroy');
});

Route::prefix('admin/notification')->name('admin.')->middleware(['auth', 'admin'])->group(function(){
   // お知らせ登録一覧
   Route::get('/index', [NotificationController::class,'index'])->name('notification.index');
   // お知らせ登録画面表示
   Route::get('/create', [NotificationController::class,'create'])->name('notification.create');
   // お知らせ登録
   Route::post('/store', [NotificationController::class,'store'])->name('notification.store');
   // お知らせ詳細表示
   Route::get('/show/{notification}', [NotificationController::class,'show'])->name('notification.show');
   // お知らせ詳細更新
   Route::put('/update/{notification}', [NotificationController::class,'update'])->name('notification.update');
   // お知らせ詳細削除
   Route::delete('/destroy/{notification}', [NotificationController::class,'destroy'])->name('notification.destroy');
});



// ログイン
Route::get('/login', [LoginController::class, 'login'])->name('login.form');
// ログイン処理
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
// ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 登録関連
Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

//ユーザー画面（トップページ）
Route::get('/', [UserController::class, 'user'])->name('top');





/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
