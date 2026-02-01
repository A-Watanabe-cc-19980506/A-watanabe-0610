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
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
  //追記（ここは削除行）
//商品登録画面表示　管理者の場所に記載あり
//DBにデータ保存
  Route::post('/product', 'admin\ProductController@store')
    ->name('product.store');

  //商品一覧・詳細・削除機能
//商品一覧画面表示
  Route::get('/product', 'admin\ProductController@index')
    ->name('product.index');
  //商品詳細表示
  Route::get('/product/{product}', 'admin\ProductController@show')
    ->name('product.show');
  //商品削除
  Route::delete('/product/{product}', 'admin\ProductController@destroy')
    ->name('product.destroy');
  //商品削除後のトップへ更新
  Route::get('/product', 'admin\ProductController@index')
    ->name('product.index');

  //商品詳細画面・機能実装
//商品詳細表示
  Route::get('/product/{product}', 'admin\ProductController@show')
    ->name('product.show');
  //商品更新実行
  Route::put('/product/{product}', 'admin\ProductController@update')
    ->name('product.update');
  //更新後トップへ戻る
  Route::get('/product', 'admin\ProductController@index')
    ->name('product.index');
  //商品詳細の戻るボタン
  Route::get('/product', 'admin\ProductController@index')
    ->name('product.index');

  //お知らせ登録画面
//おしらせ登録画面表示　管理者の場所に記載あり
//登録画面表示
  Route::get('/notification/add', 'admin\NotificationController@add')->name('notification.add');
  //DBにデータ保存
  Route::post('/notification', 'admin\NotificationController@store')
    ->name('notification.store');

  //おしらせ一覧・詳細・削除機能
//おしらせ一覧画面表示
  Route::get('/notification', 'admin\NotificationController@index')
    ->name('notification.index');
  //おしらせ詳細表示
  Route::get('/notification/{notification}', 'admin\NotificationController@show')
    ->name('notification.show');
  //おしらせ削除
  Route::delete('/notification/{notification}', 'admin\NotificationController@destroy')
    ->name('notification.destroy');
  //おしらせ削除後のトップへ更新
  Route::get('/notification', 'admin\NotificationController@index')
    ->name('notification.index');

  //商品詳細画面・機能実装
//商品詳細表示
  Route::get('/notification/{notification}', 'admin\NotificationController@show')
    ->name('notification.show');
  //商品更新実行
  Route::put('/notification/{notification}', 'admin\NotificationController@update')
    ->name('notification.update');
  //更新後トップへ戻る
  Route::get('/notification', 'admin\NotificationController@index')
    ->name('notification.index');
  //商品詳細の戻るボタン
  Route::get('/notification', 'admin\NotificationController@index')
    ->name('notification.index');
});

//トップページの表示
Route::get('/', action: 'UserController@index')->name('user.index');
//ログインページ表示
Route::get('/login', action: 'LoginController@index')->name('login');
//送信機能
Route::post('/login', 'LoginController@login')
  ->name('post.login');
//ユーザー
Route::get('/', 'UserController@index')
  ->name('user.index');
// 会員登録入力画面
Route::get('/registration/index', action: 'RegistrationController@create')
  ->name('registration.index');
// 登録情報確認画面
Route::post('/registration/confirm', 'RegistrationController@show')
  ->name('registration.confirm');
// 登録完了画面
Route::post('/registration/completed', 'RegistrationController@store')
  ->name('registration.completed');
//ログアウト処理
Route::post('/logout', 'LoginController@logout')
  ->name('logout');
//ログアウト後画面表示
Route::get('/', 'UserController@index')
  ->name('user.index');

