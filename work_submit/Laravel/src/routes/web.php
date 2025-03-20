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
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});
