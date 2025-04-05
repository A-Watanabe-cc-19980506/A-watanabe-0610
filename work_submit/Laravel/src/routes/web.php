<?php

use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureAdminUser;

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
Route::middleware(EnsureAdminUser::class)->group(function () {

  // 管理画面トップ
  Route::get('/admin', 'admin\AdminController@index')->name('admin.index');

  ////商品関連////
  // 商品一覧画面
  Route::get('/admin/product', 'admin\ProductController@index')->name('admin.product');

  // 商品登録画面
  Route::get('/admin/product/add', 'admin\ProductController@add')->name('admin.product.add');

  // 商品登録
  Route::post('/admin/product', 'admin\ProductController@register')->name('admin.product.register');

  // 商品削除 idをそのままcontrollerに引き渡し
  Route::get('/admin/product/delete/{id}', 'admin\ProductController@delete')->name('admin.product.delete');

  // 商品詳細画面 productモデルIDを参照してproductモデルをcontrollerに引き渡し
  Route::get('/admin/product/detail/{product}', 'admin\ProductController@detail')->name('admin.product.detail');

  // 商品詳細更新
  Route::post('/admin/product/detail', 'admin\ProductController@update')->name('admin.product.detail');

  ////お知らせ関連/////
  // お知らせ一覧画面
  Route::get('/admin/notification', 'admin\NotificationController@index')->name('admin.notification');

  // お知らせ登録画面
  Route::get('/admin/notification/add', 'admin\NotificationController@add')->name('admin.notification.add');

  // お知らせ登録
  Route::post('/admin/notification', 'admin\NotificationController@register')->name('admin.notification.register');

  // お知らせ削除 idをそのままcontrollerに引き渡し
  Route::get('/admin/notification/delete/{id}', 'admin\NotificationController@delete')->name('admin.notification.delete');

  // お知らせ詳細画面 notificationモデルIDを参照してnotificationモデルをcontrollerに引き渡し
  Route::get('/admin/notification/detail/{notification}', 'admin\NotificationController@detail')->name('admin.notification.detail');

  // お知らせ詳細更新
  Route::post('/admin/notification/detail', 'admin\NotificationController@update')->name('admin.notification.detail');
});

////認証関係////
//登録画面
Route::view('/auth/register', 'auth.register');

//登録確認画面
Route::post('/auth/confirm', 'AuthController@confirm');

//完了画面
Route::post('/auth/complete', 'AuthController@complete');

//ログイン画面
Route::get('/auth/login', 'AuthController@login');

//ログイン認証
Route::post('/auth/login', 'AuthController@authLogin');

//ログアウト
Route::get('/auth/logout', 'AuthController@logout');

////トップ画面関係////
//トップ画面
Route::view('/top', 'top');

//トップ画面商品詳細 productモデルIDを参照してproductモデルをcontrollerに引き渡し
Route::get('/product/detail/{product}', 'ProductController@detail');

//お気に入り機能
Route::post('/product/detail/favorite', 'ProductController@favorite');

//カテゴリー別画面 categoryモデルIDを参照してcategoryモデルをcontrollerに引き渡し
Route::get('/product/category/{category}', 'ProductController@categoryIndex');

//お知らせ一覧画面
Route::get('/notification', 'NotificationController@index');

//お知らせ詳細画面 notificationモデルIDを参照してnotificationモデルをcontrollerに引き渡し
Route::get('/notification/detail/{notification}', 'NotificationController@detail');
