<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NoticeController;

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
  // 商品登録画面と処理
  Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
  Route::post('/products', [ProductController::class, 'store'])->name('products.store');
  // 商品一覧画面
  Route::get('/products', [ProductController::class, 'index'])->name('products.index');
  // 商品論理削除
  Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
  // 商品詳細
  Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
  // 商品詳細更新
  Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
  // お知らせ登録画面と処理
  Route::get('/notices/create', [NoticeController::class, 'create'])->name('notices.create');
  Route::post('/notices', [NoticeController::class, 'store'])->name('notices.store');
  // お知らせ一覧
  Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
  // お知らせ論理削除
  Route::delete('/notices/{id}', [NoticeController::class, 'destroy'])->name('notices.destroy');
  // お知らせ詳細
  Route::get('/admin/notices/{id}/edit', [NoticeController::class, 'edit'])->name('notices.edit');
  // お知らせ詳細
  Route::get('/notices/{id}/edit', [NoticeController::class, 'edit'])->name('notices.edit');
  // お知らせ詳細更新
  Route::put('/notices/{id}', [NoticeController::class, 'update'])->name('notices.update');
});


// ログイン・ログアウト用
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);


// 会員登録画面つなげる
Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register/confirm', [RegisterController::class, 'showConfirm']);
Route::post('/register/complete', [RegisterController::class, 'showComplete']);

// トップページ
Route::get('/', [UserController::class, 'index'])->name('user.index');
