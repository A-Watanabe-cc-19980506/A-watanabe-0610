<?php

use Illuminate\Support\Facades\Route;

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

// トップ画面表示
Route::get('/Noname/top', 'user\TopController@top')->name('top');

//ログイン画面表示
Route::get('/login', 'user\LoginController@showLogin')->name('showLogin');
//ログイン処理
Route::post('/login', 'user\LoginController@login')->name('login');
// ログアウト処理
Route::get('/logout', 'user\LoginController@logout')->name('logout');

// 新規登録画面
Route::group(['prefix' => '/registration', 'as' => 'registration.'], function(){
  // 新規登録画面トップ
  Route::get('/', 'user\RegistrationController@index')->name('index');
  // 新規登録・確認画面
  Route::post('/confirm', 'user\RegistrationController@confirm')->name('confirm');
  // 新規登録・確認画面
  Route::post('/completed', 'user\RegistrationController@completed')->name('completed');
});

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.','middleware' =>'admin'], function(){
  // 管理画面トップ表示
  Route::get('/', 'admin\AdminController@index')->name('index');

  // 商品登録画面表示
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
  //商品登録処理
  Route::post('/product/add', 'admin\ProductController@productAdd')->name('product.add.exec');
  // 商品一覧画面表示
  Route::get('/product', 'admin\ProductController@product')->name('product.list');
  //商品削除
  Route::get('/product/delete/{id}', 'admin\ProductController@delete')->name('product.delete');
  //商品詳細画面表示
  Route::get('/product/detail/{id}', 'admin\ProductController@detail')->name('product.detail');
  //商品更新処理
  Route::post('/product/update/{id}', 'admin\ProductController@update')->name('product.update');

  //お知らせ登録画面表示
  Route::get('/notification/add', 'admin\NotificationController@add')->name('notification.add');
  //お知らせ登録処理
  Route::post('/notification/add', 'admin\NotificationController@notificationAdd')->name('notification.add.exec');
  // お知らせ一覧画面表示
  Route::get('/notification', 'admin\NotificationController@notification')->name('notification.list');
  //お知らせ削除
  Route::get('/notification/delete/{id}', 'admin\NotificationController@delete')->name('notification.delete');
  //お知らせ詳細画面表示
  Route::get('/notification/detail/{id}', 'admin\NotificationController@detail')->name('notification.detail');
  //お知らせ更新処理
  Route::post('/notification/update/{id}', 'admin\NotificationController@update')->name('notification.update');
});

//ユーザー画面
//商品詳細
Route::get('product/detail/{id}','user\TopController@productDetail')->name('product.detail');
//お気に入り登録・削除処理
Route::post('/product/detail/favorite', 'user\FavoriteController@favorite')->name('favorite');
// カテゴリ画面
Route::get('product/category/{id}', 'user\TopController@productCategory')->name('product.category');
//お知らせ画面表示
Route::get('notification/list', 'user\TopController@notification')->name('notification.list');
//お知らせ詳細画面表示
Route::get('notification/detail{id}', 'user\TopController@notificationDetail')->name('notification.detail');
