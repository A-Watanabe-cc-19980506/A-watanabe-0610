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

// 会員登録・ログイン
  //ログイン画面または未ログインのユーザー画面から会員登録
  Route::get('/register','AuthController@register')->name('register');
  //会員登録画面から確認画面
  Route::post('/register/confirm','AuthController@confirm')->name('confirm');
  //確認画面から完了画面
  Route::post('/register/complete','AuthController@complete')->name('complete');
  //ログイン画面または未ログインのユーザー画面から会員登録
  Route::get('/login', 'AuthController@login')->name('login');
  //ログイン画面からの情報を精査しリダイレクト
  Route::post('/login', 'AuthController@auth')->name('login.auth');
  Route::post('/logout', 'AuthController@logout')->name('logout');
  
  Route::group(['prefix' => 'admin', 'as' => 'admin.','middleware' => ['auth'],['is_admin']],function () {
    Route::get('/', 'admin\AdminController@index')->name('index');
    Route::resources([
      'products' => admin\ProductController::class,
      'notifications' => admin\NotificationController::class,
    ]);
  });

//ユーザー画面
  Route::get('/', 'UserController@index')->name('index');
  //ユーザートップから商品情報詳細へ
  Route::get('/products/{id}', 'UserController@productDetail')->name('products.show');
  //ユーザートップからお知らせ一覧画面へ
  Route::get('/notifications', 'UserController@notifications')->name('notifications.index');
  //お知らせ一覧画面から各お知らせ詳細へ
  Route::get('/notifications/{id}', 'UserController@notificationDetail')->name('notifications.show');
  //カテゴリ別から各カテゴリ画面へ
  Route::get('/category/{id}', 'UserController@productsByCategory')->name('category.products');

  //お気に入り登録
  Route::post('/favorite/{product}', 'FavoriteController@store')->name('api.favorite.store ');
  //お気に入り削除
  Route::delete('/favorite/{product}', 'FavoriteController@destroy')->name('api.favorite.destroy');