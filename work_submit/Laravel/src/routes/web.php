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

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

Route::group(['prefix' => '/auth', 'as' => 'auth.'], function(){
  // ログイン画面
  Route::get('/login', 'auth\AuthController@loginForm')->name('login');
  // ログイン画面(処理)
  Route::post('/login', 'auth\AuthController@login')->name('login.post');
  // ログアウト
  Route::post('/logout', 'auth\AuthController@logout')->name('logout');
});

// 新規登録
Route::group(['prefix' => '/register', 'as' => 'register.'], function(){
  // 戻るボタン
  Route::post('/back', 'register\SignUpController@back')->name('back');
  // 新規登録画面
  Route::get('/sign_up', 'register\SignUpController@sign_up')->name('sign_up');
  // 確認画面
  Route::post('/confirm', 'register\SignUpController@confirm')->name('confirm');
  // 登録完了画面
  Route::post('/complete', 'register\SignUpController@complete')->name('complete');
});

// 一般ユーザー画面
Route::group(['prefix' => '/work', 'as' => 'work.'], function(){
  // トップページ
  Route::get('/index', 'work\ItemController@index')->name('index');
  Route::post('/index', 'work\ItemController@index')->name('index.post');
});
