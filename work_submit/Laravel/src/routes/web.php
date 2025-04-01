<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\user\LoginController;
use App\Http\Controllers\user\RegistrationController;
use App\Http\Controllers\user\ConfirmController;
use App\Http\Controllers\user\UsercompleteController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\user\TopController;
use App\Http\Controllers\user\UserproductController;
use App\Http\Controllers\user\FavoriteController;
use App\Http\Controllers\user\UsernotificationController;
use App\Http\Controllers\user\CategoryController;

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;
use App\Models\Category;
use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Routing\PendingResourceRegistration;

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


//ログイン画面
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'auth'])->name('auth');
//登録画面
Route::get('/login/registration', [RegistrationController::class, 'registration'])->name('login.registration');
//確認画面
Route::post('/login/registration/confirm', [ConfirmController::class, 'confirm'])->name('registration.confirm');
//完了画面
Route::post('/login/registration/complete', [UsercompleteController::class, 'usercomplete'])->name('registration.complete');

//ユーザー画面
Route::group(['prefix' => '/user', 'as' => 'user.'], function () {
  //ユーザー画面トップ
  Route::get('/top', [TopController::class, 'top'])->name('top');
  //商品詳細
  Route::get('/product/detail/{id}', [UserproductController::class, 'detail'])->name('product.detail');
  Route::post('/product/favorite', [FavoriteController::class, 'favorite'])->name('favorite');
  //お知らせ
  Route::get('/notification', [UsernotificationController::class, 'notification'])->name('notification');
  //詳細
  Route::get('/notification/detail/{id}', [UsernotificationController::class, 'detail'])->name('notification.detail');
  //カテゴリ別ページ
  Route::get('/product/category/{id}', [CategoryController::class, 'category'])->name('product.category');
});

//ログアウト
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function () {
  Route::group(['middleware' => ['auth', 'guest']], function () {
    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/', [AdminController::class, 'index'])->name('index');
    // 商品登録画面
    Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
    Route::post('/product/add', [ProductController::class, 'addcomplete'])->name('add.complete');
    //商品一覧画面
    Route::get('/product', [ProductController::class, 'product'])->name('product');
    //商品詳細
    Route::get('/product/detail/{id}', [ProductController::class, 'detail'])->name('product.detail');
    //更新
    Route::post('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
    //商品削除
    Route::get('/product/destroy{id}', [ProductController::class, 'destroy'])->name('product.destroy');

    //お知らせ登録画面
    Route::get('/notification/add', [NotificationController::class, 'add'])->name('notification.add');
    Route::post('/notification/add', [NotificationController::class, 'addcomplete'])->name('notification.add.complete');
    //お知らせ一覧画面
    Route::get('/notification', [NotificationController::class, 'notification'])->name('notification');
    //お知らせ詳細
    Route::get('/notification/detail/{id}', [NotificationController::class, 'detail'])->name('notification.detail');
    //更新
    Route::post('/notification/update/{id}', [NotificationController::class, 'update'])->name('notification.update');
    //お知らせ削除
    Route::get('/notification/destroy{id}', [NotificationController::class, 'destroy'])->name('notification.destroy');
  });
});
