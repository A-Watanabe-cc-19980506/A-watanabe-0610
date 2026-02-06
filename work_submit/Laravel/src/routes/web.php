<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\admin\ProductController;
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
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function () {
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');
  // 商品登録画面
  Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
  //商品の登録・一覧・詳細・更新・削除
  Route::resources([
    'products' => ProductController::class,
  ]);
  Route::post('/product', [ProductController::class, 'store'])->name('product.store');
  Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
  Route::get('/product', [ProductController::class, 'index'])->name('product.index');
  Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('product.destroy');
  Route::put('/product/{product}', [ProductController::class, 'update'])->name('product.update');

  //おしらせ登録画面表示
  Route::get('/notification/add', [NotificationController::class, 'add'])->name('notification.add');
  //お知らせの登録・一覧・詳細・更新・削除
  Route::resources([
    'notifications' => NotificationController::class,
  ]);
  Route::resource('notifications', NotificationController::class);
  Route::post('/notification', [NotificationController::class, 'store'])->name('notification.store');
  Route::get('/notification/{notification}', [NotificationController::class, 'show'])->name('notification.show');
  Route::get('/notification', [NotificationController::class, 'index'])->name('notification.index');
  Route::delete('/notification/{notification}', [NotificationController::class, 'destroy'])->name('notification.destroy');
  Route::put('/notification/{notification}', [NotificationController::class, 'update'])->name('notification.update');



});

//トップページの表示
Route::get('/', [LoginController::class, 'index'])->name('user.index');
//ログインページ表示
Route::get('/login', [LoginController::class, 'index'])->name('login');
//送信機能
Route::post('/login', [LoginController::class, 'login'])
  ->name('post.login');
//ユーザー
Route::get('/', [UserController::class, 'index'])
  ->name('user.index');
// 会員登録入力画面
Route::get('/registration/index', [RegistrationController::class, 'create'])
  ->name('registration.index');
// 登録情報確認画面
Route::post('/registration/confirm', [RegistrationController::class, 'show'])
  ->name('registration.confirm');
// 登録完了画面
Route::post('/registration/completed', [RegistrationController::class, 'store'])
  ->name('registration.completed');
//ログアウト処理
Route::post('/logout', [LoginController::class, 'logout'])
  ->name('logout');
//ログアウト後画面表示
Route::get('/', [UserController::class, 'index'])
  ->name('user.index');

