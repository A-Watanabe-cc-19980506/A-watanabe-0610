<?php

use App\Http\Controllers\FavoriteController;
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
//商品情報関連
Route::group(['prefix' => '/product', 'as' => 'admin.' ],function(){ 
  //商品登録画面
  Route::get('/add', 'admin\ProductController@add')->name('product.add')->middleware('login');
  //商品一覧画面
  Route::get('/list', 'admin\ProductController@list')->name('product.list')->middleware('login');
  //商品追加
  Route::post('/regist', 'admin\ProductController@regist')->name('product.regist')->middleware('login');
  //商品詳細
  Route::get('/detail', 'admin\ProductController@detail')->name('product.detail')->middleware('login');
  //商品情報更新
  Route::post('/update', 'admin\ProductController@update')->name('product.update');
  //商品削除
  Route::get('/delete', 'admin\ProductController@delete')->name('product.delete');
});

//お知らせ情報関連
Route::group(['prefix' => '/notification', 'as' => 'admin.' ],function(){ 
  //お知らせ登録画面
  Route::get('/add', 'admin\NotificationController@add')->name('notification.add')->middleware('login');
  //お知らせ一覧画面
  Route::get('/list', 'admin\NotificationController@list')->name('notification.list')->middleware('login');
  //お知らせ追加
  Route::post('/regist', 'admin\NotificationController@regist')->name('notification.regist')->middleware('login');
  //お知らせ詳細
  Route::get('/detail', 'admin\NotificationController@detail')->name('notification.detail')->middleware('login');
  //お知らせ更新
  Route::post('/update', 'admin\NotificationController@update')->name('notification.update');
  //お知らせ削除
  Route::get('/delete', 'admin\NotificationController@delete')->name('notification.delete');
});

// 管理画面
Route::group(['prefix' => '/', 'as' => 'admin.'], function(){
  //各画面から管理者画面トップに戻る
  Route::get('/admin.back', 'admin\AdminController@back')->name('back');
  //ログイン画面から管理者画面へ
  Route::post('/index', 'admin\AdminController@index')->name('index')->middleware('login');
  //管理者画面から一般ユーザー画面へ
  Route::get('/admin.users', 'admin\AdminController@users')->name('users')->middleware('users');
});

//ユーザー画面全般
  //ログイン画面からの情報を精査しリダイレクト
  Route::post('/auth', 'LoginController@auth')->name('auth');
  //ログイン認証後ユーザー画面へ
  Route::get('/users', 'LoginController@users')->name('users');
  //ユーザートップから管理画面もしくは会員登録画面へ
  Route::get('/filter', 'UserController@filter')->name('filter');
  //ユーザートップから商品一覧へ
  Route::get('/product_info', 'UserController@product_info')->name('product_info');
  //ユーザートップからお知らせ一覧画面へ
  Route::get('/notification', 'LoginController@notification')->name('notification');
  //ユーザートップからお知らせ一覧画面へ
  Route::get('/announcement.list', 'UserController@announcement_list')->name('announcement_list');
  //お知らせ一覧画面から各お知らせ詳細へ
  Route::get('/announcement.detail', 'UserController@announcement_detail')->name('announcement_detail');
  //お知らせ一覧画面からユーザートップへ
  Route::get('/users.back', 'UserController@back')->name('back');

  //カテゴリ別から各カテゴリ画面へ
  Route::get('/fashion', 'UserController@fashion')->name('fashion');
  //カテゴリ別から各カテゴリ画面へ
  Route::get('/hobby', 'UserController@hobby')->name('hobby');
  //カテゴリ別から各カテゴリ画面へ
  Route::get('/book', 'UserController@book')->name('book');
  
//お気に入り登録関連
  Route::post('/api/favorite/store', 'FavoriteController@store')->name('store');
  

//会員登録関連
  //ログイン画面または未ログインのユーザー画面から会員登録
  Route::get('/register','RegisterController@register')->name('register');
  //会員登録画面から確認画面
  Route::post('/confirm','ConfirmController@confirm')->name('confirm');
  //確認画面から完了画面
  Route::post('/complete','CompleteController@complete')->name('complete');

  //外部からのアクセスまとめ
    //ゲットでログイン画面へ
    Route::get('/login', 'LoginController@logout')->name('logout');
    //ゲットで管理者画面へ
    Route::get('/index', 'LoginController@index')->name('index')->middleware('login');