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
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin']], function () {
    // 管理画面トップ
    Route::get('/', 'admin\AdminController@index')->name('index');
    // 商品登録画面
    Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

// 一般ユーザー画面
Route::group(['as' => 'user.'], function () {
    // 一般ユーザー画面トップ
    Route::get('/', 'UserController@index')->name('index');
});

/*
|==========================================================================
| 会員登録・認証
|==========================================================================
*/
// 会員登録画面表示
Route::get('/register', 'RegisterController@showRegister')->name('register.form');
// 確認処理
Route::post('/register', 'RegisterController@postConfirm')->name('register.confirm');
// 確認画面表示
Route::get('/register/confirm', 'RegisterController@showConfirm')->name('register.showConfirm');
// 会員登録処理・完了画面表示
Route::post('/register/complete', 'RegisterController@register')->name('register.complete');

// ログイン画面表示
Route::get('/login', 'LoginController@showLogin')->name('login.form');
// ログイン処理
Route::post('/login', 'LoginController@login')->name('login');
// ログアウト処理
Route::post('/logout', 'LoginController@logout')->name('logout');
