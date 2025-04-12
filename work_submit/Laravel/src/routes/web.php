<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\register\SignUpController;
use App\Http\Controllers\work\ItemController;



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
Route::prefix('admin')->name('admin.')->group(function(){
  // 管理画面トップ
  Route::get('/', [AdminController::class,'index'])->name('index');
  // 商品登録画面
  Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
  // 商品登録処理
  Route::post('/product/create', [ProductController::class, 'create'])->name('product.create');
  // 商品一覧画面
  Route::get('/product/index', [ProductController::class, 'index'])->name('product.index');
  // 商品詳細画面
  Route::get('/product/detail/{id}', [ProductController::class, 'detail'])->name('product.detail');
  // 商品更新処理
  Route::put('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
  // 商品削除処理
  Route::delete('/product/delete/{id}', [ProductController::class, 'productDelete'])->name('product.delete');

  // お知らせ画面
  Route::get('notification/add',[NotificationController::class, 'add'])->name('notification.add');
  // お知らせ登録処理
  Route::post('notification/create', [NotificationController::class, 'create'])->name('notification.create');
  // お知らせ一覧画面
  Route::get('notification/index', [NotificationController::class, 'index'])->name('notification.index');
  // お知らせ詳細画面
  Route::get('notification/detail/{id}', [NotificationController::class, 'detail'])->name('notification.detail');
  // お知らせ更新処理
  Route::put('notification/update/{id}', [NotificationController::class, 'update'])->name('notification.update');
  // お知らせ削除処理
  Route::delete('notification/delete/{id}', [NotificationController::class, 'notificationDelete'])->name('notification.delete');
});

Route::prefix('notification')->name('notification.')->group(function(){
  // ユーザーお知らせ一覧画面
  Route::get('/list', [NotificationController::class, 'list'])->name('list');
  // ユーザーお知らせ詳細お知らせ画面
  Route::get('/detail/{id}', [NotificationController::class, 'notification_detail'])->name('detail');
});

Route::prefix('auth')->name('auth.')->group(function(){
  // ログイン画面
  Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
  // ログイン画面(処理)
  Route::post('/login', [AuthController::class, 'login'])->name('login.post');
  // ログアウト
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// 新規登録
Route::prefix('register')->name('register.')->group(function(){
  // 戻るボタン
  Route::post('/back', [SignUpController::class, 'back'])->name('back');
  // 新規登録画面
  Route::get('/sign_up', [SignUpController::class, 'sign_up'])->name('sign_up');
  // 確認画面
  Route::post('/confirm', [SignUpController::class, 'confirm'])->name('confirm');
  // 登録完了画面
  Route::post('/complete', [SignUpController::class, 'complete'])->name('complete');
});

// 一般ユーザー画面
Route::prefix('work')->name('work.')->group(function(){
  // トップページ
  Route::get('/index', [ItemController::class, 'index'])->name('index');
  Route::post('/index', [ItemController::class, 'index'])->name('index.post');
  // ユーザー商品詳細画面
  Route::get('/detail/{id}', [ItemController::class, 'detail'])->name('detail');
  // お気に入り機能
  Route::post('/favorites', [ItemController::class, 'favorites'])->name('favorites');
  // カテゴリページ
  Route::get('/category/{id}', [ItemController::class, 'category'])->name('category');
});
