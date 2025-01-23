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
// トップ画面
Route::get('/Noname/top', 'user\TopDetailController@topView')->name('top');
// ログイン
Route::get('/login', 'user\AuthController@loginView')->name('login');
Route::post('/login', 'user\AuthController@userLogin')->name('login');
// ログアウト
Route::get('/logout', 'user\AuthController@userLogout')->name('logout');
// 会員登録
Route::get('/registration', 'user\UserRegistrationController@registView')->name('registration');
// 確認画面
Route::get('/registration/confirm', 'user\UserRegistrationController@registView')->name('confirm');
Route::post('/registration/confirm', 'user\UserRegistrationController@postValidates')->name('confirm');
// 完了画面
Route::post('/registration/complete', 'user\UserRegistrationController@complete')->name('complete');
// 商品詳細
Route::get('/product/detail/{id}', 'user\product\ProductDetailController@detailView')->name('product.detail');
// お気に入り
Route::post('/product/detail/favorite', 'user\FavoriteController@register')->name('favorite');
// カテゴリ別商品一覧
Route::get('/product/category/{id}', 'user\product\CategoryController@categoryView')->name('category');
// お知らせ一覧
Route::get('/notification/list', 'user\NotificationController@listView')->name('notification');
// お知らせ詳細
Route::get('/notification/detail/{id}', 'user\NotificationController@detailView')->name('notification.detail');


// 管理画面
Route::middleware(['AdminMiddleware'])->group(function(){
  Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
    Route::get('/', 'admin\AdminController@index')->name('index');
    // 商品登録
    Route::get('/product/add', 'admin\ProductController@addView')->name('product.add');
    Route::post('/product/add', 'admin\ProductController@add')->name('product.add');
    // 商品一覧
    Route::get('/product/list', 'admin\ProductController@listView')->name('product.list');
    Route::get('/product/delete/{id}', 'admin\ProductController@listDelete')->name('product.delete');
    // 商品詳細
    Route::get('/product/detail/{id}', 'admin\ProductController@detailView')->name('product.detail');
    Route::post('/product/detail/{id}', 'admin\ProductController@update')->name('product.update');
    // お知らせ登録
    Route::get('/notification/add', 'admin\NotificationController@addView')->name('notification.add');
    Route::post('/notification/add', 'admin\NotificationController@add')->name('notification.add');
    // お知らせ一覧
    Route::get('/notification/list', 'admin\NotificationController@listView')->name('notification.list');
    Route::get('/notification/delete/{id}', 'admin\NotificationController@listDelete')->name('notification.delete');
    // お知らせ詳細
    Route::get('/notification/detail/{id}', 'admin\NotificationController@detailView')->name('notification.detail');
    Route::post('/notification/detail/{id}', 'admin\NotificationController@update')->name('notification.update');
  });
});
