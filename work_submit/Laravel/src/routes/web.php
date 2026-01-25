<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\RegisterController; 
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\admin\NotificationController;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.' ,'middleware' => 'admin'], function(){
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');

  // ===== 商品管理 =====

  // 商品一覧
  Route::get('/products', [ProductController::class, 'index'])
      ->name('products.index');

  // 商品登録
  Route::post('/products', [ProductController::class, 'store'])
      ->name('admin.products.store');

   // 商品登録画面
  Route::get('/product/add',  [ProductController::class, 'add'])
      ->name('product.add');

  // 商品登録処理
  Route::post('/product/add', [ProductController::class, 'store'])
      ->name('products.store');

  // 商品削除
  Route::delete('/products/{id}', [ProductController::class, 'destroy'])
      ->name('products.destroy');

  // 商品編集画面
  Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
      ->name('products.edit');

  // 商品更新
  Route::put('/products/{id}', [ProductController::class, 'update'])
      ->name('products.update');


// ===== お知らせ管理 =====

  // お知らせ一覧
  Route::get('/notifications', [NotificationController::class, 'index'])
      ->name('notifications.index');

  // お知らせ登録画面
  Route::get('/notifications/create', [NotificationController::class, 'create'])
      ->name('notifications.create');

  // お知らせ登録
  Route::post('/notifications', [NotificationController::class, 'store'])
      ->name('notifications.store');

  // お知らせ削除
  Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])
      ->name('notifications.destroy');

  // お知らせ編集
  Route::get('/notifications/{id}/edit', [NotificationController::class, 'edit'])
      ->name('notifications.edit');

  // お知らせ更新
  Route::put('/notifications/{id}', [NotificationController::class, 'update'])
      ->name('notifications.update');
});

// 会員登録画面
Route::get('/register', [RegisterController::class, 'index'])->name('register.index');

// 確認画面
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');

// 戻る処理
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');

// 完了画面
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

// トップページ用
Route::get('/top', function () {return view('top');});

// ログイン画面
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');

// ログイン処理
Route::post('/login', [LoginController::class, 'login'])->name('login');

// 一般ユーザー用のページ
Route::get('/', [UserController::class, 'index'])->name('user.index')->middleware('auth');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 未ログイン用トップ画面
Route::get('/top', function () {return view('user.top');})->name('top');

