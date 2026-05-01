<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SignUpController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\ProductController as UserProductController;
use App\Http\Controllers\admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\NotificationController as UserNotificationController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CategoryController;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => 'admin'], function(){
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');
  // 商品登録画面
  Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
  //商品登録処理
  Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
  //商品一覧
  Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
  //商品登録編集（詳細）
  Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
  //処理
  Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
  //削除
  Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
  //お知らせ登録画面
  Route::get('/notifications/create', [AdminNotificationController::class, 'create'])->name('notifications.create');
  //お知らせ登録処理
  Route::post('/notifications', [AdminNotificationController::class, 'store'])->name('notifications.store');
  //お知らせ一覧
  Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
  //お知らせ登録編集（詳細）
  Route::get('/notifications/{notification}/edit', [AdminNotificationController::class, 'edit'])->name('notifications.edit');
  //処理
  Route::put('/notifications/{notification}', [AdminNotificationController::class, 'update'])->name('notifications.update');
  //削除
  Route::delete('/notifications/{notification}', [AdminNotificationController::class, 'destroy'])->name('notifications.destroy');
});

//画面トップ
Route::get('/', [UserController::class, 'index'])->name('home');
//商品詳細
Route::get('/products/{product}', [UserProductController::class, 'show'])->name('products.show');
Route::middleware('auth')->group(function(){
  //お気に入り登録
  Route::post('/products/{product}/favorite', [FavoriteController::class, 'store'])->name('favorite.store');
  //削除
  Route::delete('/products/{product}/favorite', [FavoriteController::class, 'destroy'])->name('favorite.destroy');
});

//カテゴリーずつの商品一覧
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('category.show');
//お知らせ一覧
Route::get('/notifications', [UserNotificationController::class, 'index'])->name('notifications.list');
//お知らせ詳細画面
Route::get('/notifications/{notification}', [UserNotificationController::class, 'show'])->name('notifications.show');






/*ログイン画面*/
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
/*ログアウト*/
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


/*登録画面*/
Route::get('/sign-up', [SignUpController::class, 'showSignupForm'])->name('sign-up.showSignupForm');
/*確認画面*/
Route::post('/sign-up/confirm', [SignUpController::class, 'confirm'])->name('sign-up.confirm');
/*完了画面*/
Route::post('/sign-up/complete', [SignUpController::class, 'complete'])->name('sign-up.complete');



