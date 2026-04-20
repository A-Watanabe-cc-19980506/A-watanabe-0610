<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;



// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])
  ->name('index');
  //管理者用ユーザートップ
  Route::get('/top', [AdminController::class,'userTop'])->name('top');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

//ゲストトップ
Route::get('/', [TopController::class, 'toppage'])->name ('guest.top');
//会員トップページ
Route::get('/members/top', 
[TopController::class, 'members_top'])->name ('members.top');

//ログインページ
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
//ログイン処理
Route::post('/login',  [AuthController::class, 'login'])->name('login.submit');
// ログアウト機能
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// 会員登録
//入力画面
Route::get('/registration', [RegistrationController::class, 'showRegister'])->name ('registration');
Route::post('/registration',[RegistrationController::class, 'showRegister']);
//確認画面
Route::post('/confirm', [RegistrationController::class, 'confirm'])->name ('confirm');
//完了画面
Route::post('/complete', [RegistrationController::class, 'complete'])->name ('complete');

//商品一覧
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
//商品登録画面表示
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
//商品登録処理
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
//商品詳細面表示画
Route::get('/products/detail/{id}', [ProductController::class, 'show'])->name('products.show');
//商品更新処理
Route::post('/products/detail/{id}', [ProductController::class, 'update'])->name('products.update');
//商品削除処理
Route::get('/products/delete/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

//お知らせ一覧
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
//お知らせ登録画面
Route::get('/notifications/create', [NotificationController::class, 'create'])->name('notifications.create');
//お知らせ登録処理
Route::post('/notifications', [NotificationController::class, 'store'])->name('notifications.store');
//お知らせ詳細表示
Route::get('/notifications/detail/{id}', [NotificationController::class, 'show'])->name('notifications.show');
//お知らせ編集画面表示
Route::get('/notifications/{id}/edit', [NotificationController::class, 'edit'])->name('notifications.edit');
//お知らせ更新処理
Route::post('/notifications/{id}', [NotificationController::class, 'update'])->name('notifications.update');
//お知らせ削除処理
Route::get('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');