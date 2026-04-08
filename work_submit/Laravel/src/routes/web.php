<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SignUpController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\NotificationControllerController;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => 'admin'], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/products/create', 'admin\ProductController@create')->name('products.create');
  //商品登録処理
  Route::post('/products', 'admin\ProductController@store')->name('products.store');
  //商品一覧
  Route::get('/products', 'admin\ProductController@index')->name('products.index');
  //商品登録編集（詳細）
  Route::get('/products/{product}/edit', 'admin\ProductController@edit')->name('products.edit');
  //処理
  Route::put('/products/{product}', 'admin\ProductController@update')->name('products.update');
  //削除
  Route::delete('/products/{product}', 'admin\ProductController@destroy')->name('products.destroy');
  //お知らせ登録画面
  Route::get('/notifications/create', 'admin\NotificationController@create')->name('notifications.create');
  //お知らせ登録処理
  Route::post('/notifications', 'admin\NotificationController@store')->name('notifications.store');
  //お知らせ一覧
  Route::get('/notifications', 'admin\NotificationController@index')->name('notifications.index');
  //お知らせ登録編集（詳細）
  Route::get('/notifications/{notification}/edit', 'admin\NotificationController@edit')->name('notifications.edit');
  //処理
  Route::put('/notifications/{notification}', 'admin\NotificationController@update')->name('notifications.update');
  //削除
  Route::delete('/notifications/{notification}', 'admin\NotificationController@destroy')->name('notifications.destroy');
});

//画面トップ
Route::get('/', 'UserController@index')->name('home');


/*ログイン画面*/
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
/*ログアウト*/
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


/*登録画面*/
Route::get('/sign-up', [SignUpController::class, 'showSignupForm'])->name('sign-up.showSignupForm');
/*確認画面*/
Route::post('/sign-up/confirm', [SignUpController::class, 'confirm'])->name('sign-up.confirm');
/*完了画面*/
Route::post('/sign-up/complete', [SignUpController::class, 'complete'])->name('sign-up.complete');



