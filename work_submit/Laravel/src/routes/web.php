<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\admin\NotificationController as AdminNotificationConroller;
use GuzzleHttp\Middleware;
use Illuminate\Notifications\Notification;


Route::prefix('admin')
     ->name('admin.')
     ->middleware(['auth','admin'])
     ->group(function (){
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::resource('product', AdminProductController::class);
        Route::resource('notification', AdminNotificationConroller::class);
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

//商品詳細ページ
Route::get('/product/{product}', [ProductController::class, 'detail'])->name('detail');

//お気に入り登録,削除
Route::middleware('auth')->group(function(){
   Route::Post('/favorite/{product}', [FavoriteController::class, 'add'])->name('favorites.add');
   Route::delete('/favorite/{product}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});

//カテゴリ
Route::get('/product/category/{category}',[CategoryController::class, 'category'])->name('category');

//お知らせ一覧
Route::get('/notification/list',[NotificationController::class,'notification'])->name('notification.list');

//お知らせ詳細
Route::get('/notification/{notification}',[NotificationController::class,'detail'])->name('notification.detail');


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
