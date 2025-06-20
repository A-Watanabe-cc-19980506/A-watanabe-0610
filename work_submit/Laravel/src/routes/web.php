<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterFormController;
use App\Http\Controllers\LoginAuthController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;
use App\Http\Controllers\user\UserProductController;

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


//登録フォーム
Route::group(['middleware' => ['guest']], function () {
  Route::group(['prefix' => '/register', 'as' => 'register.'], function () {
    //登録画面トップ
    Route::get('/input', function () {return view('/register/input');})->name('input');
    //送信処理
    Route::post('/confirm', [RegisterFormController::class, 'confirm'])->name('confirm');
    //登録処理
    Route::post('/complete', [RegisterFormController::class, 'complete'])->name('complete');
  });
});

//ログイン
Route::group(['middleware' => ['guest']], function () {
  // ログイン画面
  Route::get('login', function () {return view('login');})->name('login');
  // ログイン処理
  Route::post('login', [LoginAuthController::class, 'login'])->name('loginExec');
});
// ログアウト
Route::group(['middleware' => ['auth']],function () {
  // ログアウト画面
  Route::get('logout', function () {return view('logout');})->name('logout');
  // ログアウト処理
  Route::get('logoutExec', [LoginAuthController::class, 'logout'])->name('logoutExec');
});


//ユーザー画面
// ユーザー画面トップ
Route::get('/', [UserProductController::class,'top'])->name('user.top');


// 管理画面
Route::group(['middleware' => ['auth', 'adminAuth']], function (){
  Route::group(['prefix' => '/admin', 'as' => 'admin.'], function () {
    // 管理画面トップ
    Route::get('/', 'admin\AdminController@index')->name('index');

    // 商品登録画面
    Route::get('product/add', [ProductController::class, 'add'])->name('product.add');
    // 商品登録処理
    Route::post('product/add', [ProductController::class, 'addExec'])->name('product.add.exec');
    // 商品一覧画面
    Route::get('product/', [ProductController::class, 'show'])->name('product.top');
    // 商品削除
    Route::delete('product/{id}',[ProductController::class,'delete'])->name('product.delete');
    // 商品詳細画面
    Route::get('product/detail/{id}', [ProductController::class, 'detail'])->name('product.detail');
    // 商品更新処理
    Route::put('product/detail/{id}',[ProductController::class, 'update'])->name('product.update');

    // お知らせ登録画面
    Route::get('notification/add',function(){return view('admin/notification/add');})->name('notification.add');
    // お知らせ登録処理
    Route::post('notification/add', [NotificationController::class, 'add'])->name('notification.add.exec');
    // お知らせ一覧画面
    Route::get('notification/', [NotificationController::class, 'show'])->name('notification.top');
    // お知らせ削除
    Route::delete('notification/{id}', [NotificationController::class, 'delete'])->name('notification.delete');
    // お知らせ詳細画面
    Route::get('notification/detail/{id}', [NotificationController::class, 'detail'])->name('notification.detail');
    // お知らせ更新処理
    Route::put('notification/detail/{id}', [NotificationController::class, 'update'])->name('notification.update');
  });
});