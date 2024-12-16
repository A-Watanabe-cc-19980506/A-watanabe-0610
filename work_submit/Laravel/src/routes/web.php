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
Route::group(['prefix' => '/login', 'as' => 'login.'], function(){
  //ログイン画面
  Route::get('/', 'LoginController@showLogin')->name('showLogin');
  //ログイン処理
  Route::post('/','LoginController@login')->name('login');
  //ログアウト処理
  Route::get('/logout','LoginController@logout')->name('logout');
});
// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.','middleware' =>['auth','admin']], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  //商品一覧表示
  Route::get('/product','admin\ProductController@showIndex')->name('showProductIndex');
  // 商品登録画面表示
  Route::get('/product/add', 'admin\ProductController@showAdd')->name('showProductAdd');
  //商品登録実行
  Route::post('/product/add','admin\ProductController@add')->name('productAdd');
  //商品登録削除
  Route::get('/product/delete/{id}','admin\ProductController@destroy')->name('productDelete');
  //商品詳細表示
  Route::get('/product/detail/{id}','admin\ProductController@detail')->name('productDetail');
  //商品更新実行
  Route::post('/product/detail','admin\ProductController@update')->name('productUpdate');
  //お知らせ登録画面表示
  Route::get('/notification/add','admin\NotificationController@showAdd')->name('showNotificationAdd');
  //お知らせ登録実行
  Route::post('/notification/add','admin\NotificationController@add')->name('notificationAdd');
  //お知らせ一覧表示
  Route::get('/notification','admin\NotificationController@showIndex')->name('showNotificationIndex');
  //お知らせ登録削除
  Route::get('/notification/delete/{id}','admin\NotificationController@destroy')->name('notificationDelete');
  //お知らせ詳細表示
  Route::get('/notification/detail/{id}','admin\NotificationController@detail')->name('notificationDetail');
  //お知らせ更新実行
  Route::post('/notification/detail}','admin\NotificationController@update')->name('notificationUpdate');
});
Route::group(['prefix' => '/registration', 'as' => 'registration.'], function(){
  //新規会員登録画面
  Route::get('/index', 'registration\IndexController@index')->name('index');
  //登録情報確認
  Route::post('/comfirm', 'registration\IndexController@confirm')->name('confirm');
  //情報登録
  Route::post('/completed','registration\IndexController@completed')->name('completed');
});
//トップ画面
Route::group(['prefix' => '/laravel', 'as' => 'laravel.'], function(){
  // 商品トップ
  Route::get('/', 'LaravelController@index')->name('index');
  //商品詳細表示
  Route::get('/product/detail/{id}','LaravelController@detail')->name('showDetail');
  //お気に入り登録
  Route::post('/favorite','LaravelController@favorite')->name('favorite');
  //カテゴリ別表示
  Route::get('/product/category/{id}','LaravelController@showCategory')->name('showCategory');
  //お知らせ一覧表示
  Route::get('notification/list','LaravelController@showNotification')->name('showNotificationList');
  //お知らせ詳細表示
  Route::get('notification/detail/{id}','LaravelController@showNotificationDetail')->name('showNotificationDetail');
});
