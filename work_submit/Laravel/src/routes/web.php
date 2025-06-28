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
Route::group(['prefix' => '/', 'as' => '' ,['middleware' => ['users']]], function(){
  //ログイン画面または未ログインのユーザー画面から会員登録
  Route::get('/register','AuthController@register')->name('register');
  //会員登録画面から確認画面
  Route::post('/confirm','AuthController@confirm')->name('confirm');
  //確認画面から完了画面
  Route::post('/complete','AuthController@complete')->name('complete');
  //ゲットでログイン画面へ
  Route::get('/login', 'AuthController@login')->name('login');
  //ログイン画面からの情報を精査しリダイレクト
  Route::get('/', 'AuthController@auth')->name('auth');
  Route::get('/admin', 'AuthController@index')->name('index');
});

Route::resources([
  'products' => ProductsController::class,
  'notifications' => NotificationsController::class,
]);

//ユーザー画面
  //ユーザートップから商品一覧へ
  Route::get('/products/{id}', 'UserController@product_info')->name('product_info')->middleware('users');
  //ユーザートップからお知らせ一覧画面へ
  Route::get('/notifications', 'UserController@notification')->name('notification')->middleware('users');
  //お知らせ一覧画面から各お知らせ詳細へ
  Route::get('/notifications/{id}', 'UserController@notification')->name('notification')->middleware('users');
  //ログアウト
  Route::get('/logout', 'UserController@logout')->name('logout');
  //カテゴリ別から各カテゴリ画面へ
  Route::get('/category/{id}', 'UserController@fashion')->name('fashion')->middleware('users');