<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.','middleware' => ['auth', 'is_admin'],
], function ()
{
  // 管理者なら管理者画面へ
  Route::get('/', [AdminController::class, 'index'])->name('index');
  // 商品一覧
  Route::get('/product', [ProductController::class, 'product'])->name('product');
  // 商品一覧post
  Route::post('/product', [ProductController::class, 'product_post'])->name('product.post');
  // 商品詳細
  Route::get('/product/detail/{id}', [ProductController::class, 'product_detail'])->name('product.detail');
  // 更新
  Route::post('/product/detail/{id}/update', [ProductController::class, 'update'])->name('product.update');
  // 削除
  Route::delete('/product/{id}', [ProductController::class, 'delete'])->name('products.delete');
  // 商品登録画面
  Route::get('/product/add', [ProductController::class, 'see'])->name('product.see');
  // 商品を登録
  Route::post('/product/add', [ProductController::class, 'add'])->name('product.add');
  // お知らせ一覧
  Route::get('/notification', [NotificationController::class, 'notification'])->name('notification');
  // お知らせ一覧post
  Route::post('/notification', [NotificationController::class, 'notification_post'])->name('notification.post');
  // お知らせ詳細
  Route::get('/notification/detail/{id}', [NotificationController::class, 'notification_detail'])->name('notification.detail');
  // 更新
  Route::post('/notification/detail/{id}/update', [NotificationController::class, 'update'])->name('notification.update');
  // 削除
  Route::delete('/notification/{id}', [NotificationController::class, 'delete'])->name('notification.delete');
  // お知らせ一覧画面を表示
  Route::get('/notification/add', [NotificationController::class, 'see'])->name('notification.see');
  // お知らせを登録
  Route::post('/notification/add', [NotificationController::class, 'add'])->name('notification.add');
});

// 登録画面
Route::get('/register', [RegisterController::class, 'register'])->name('register');
// 確認画面
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('confirm');
// 完了画面
Route::post('/register/complete',[RegisterController::class, 'complete']
)->name('complete');

// ログイン
Route::get('/login', [LoginController::class, 'login'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'login_go'])->name('login_go');
// ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// ログアウト画面
Route::get('/logout', [LoginController::class, 'logout_show'])->name('logout.show');

// top画面
Route::get('/', [TopController::class, 'top'])->name('top');

Route::get('/', [AdminController::class, 'admin_top'])->name('top');