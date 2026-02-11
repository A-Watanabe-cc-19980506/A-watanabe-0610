<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\admin\NoticeController as AdminNoticeController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\User\FavoriteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\User\NoticeController as UserNoticeController;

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

// 管理画面
Route::group([
  'prefix' => 'admin',
  'as' => 'admin.',
  'middleware' => 'admin',
], function () {
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');
  // 商品管理
  Route::resource('products', AdminProductController::class)->except(['show']);
  // お知らせ管理
  Route::resource('notices', AdminNoticeController::class)->except(['show']);
});


// ログイン・ログアウト用
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


// 会員登録画面つなげる
Route::get('/register', [RegisterController::class, 'index'])->name('register.index');
Route::post('/register/confirm', [RegisterController::class, 'showConfirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'showComplete'])->name('register.complete');

// トップページ
Route::get('/', [UserProductController::class, 'index'])->name('user.index');
Route::get('/products/{product_id}', [UserProductController::class, 'show'])->name('products.show');

// お気に入り機能
Route::post('/favorites/{product_id}', [FavoriteController::class, 'store'])
  ->name('favorites.store')
  ->middleware('auth');
Route::delete('/favorites/{product_id}', [FavoriteController::class, 'destroy'])->middleware('auth'); 

// カテゴリ
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// ユーザートップお知らせ
Route::get('/notices', [UserNoticeController::class, 'index'])->name('notices.index');
Route::get('/notices/{id}', [UserNoticeController::class, 'show'])->name('notices.show');