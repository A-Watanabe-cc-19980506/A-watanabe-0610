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

// 会員登録機能
Route::group(['prefix' => '', 'as' => 'login.'], function(){
 // ログイン画面
  Route::get('/signin', 'login\LoginController@signin')->name('signin');
  Route::post('/signin', 'login\LoginController@verify')->name('verify');
  Route::post('/signout', 'login\LoginController@signout')->name('signout');
 // 会員登録画面
  Route::get('/signup', 'login\SignupController@signup')->name('signup');
 // 会員登録確認画面
  Route::post('/signup/confirm', 'login\SignupController@confirm')->name('signup.confirm');
  Route::get('/signup/confirm', 'login\SignupController@confirmView')->name('signup.confirm.view');
 // 会員登録完了画面
  Route::post('/signup/finish', 'login\SignupController@finish')->name('signup.finish');
});

// ユーザー画面
Route::group(['prefix' => '', 'as' => ''], function(){
  // ユーザー画面トップ
  Route::get('/', 'user\UserController@top')->name('top');
});
