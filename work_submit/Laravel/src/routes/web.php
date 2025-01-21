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
Route::get('/Noname/top', 'user\TopController@topView')->name('top');
// ログイン
Route::get('/login', 'user\LoginController@loginView')->name('login');
Route::post('/login', 'user\LoginController@userLogin')->name('login');
// ログアウト
Route::get('/logout', 'user\LogoutController@userLogout')->name('logout');
// 会員登録
Route::get('/registration', 'user\registration\RegistrationController@registView')->name('registration');
// 確認画面
Route::get('/registration/confirm', 'user\registration\RegistrationController@registView')->name('confirm');
Route::post('/registration/confirm', 'user\registration\ConfirmController@postValidates')->name('confirm');
// 完了画面
Route::post('/registration/complete', 'user\registration\CompleteController@register')->name('complete');
// 商品詳細
Route::get('/product/detail/{id}', 'user\product\ProductDetailController@detailView')->name('product.detail');
// お気に入り
Route::post('/product/detail/favorite', 'user\FavoriteController@favorite')->name('favorite');
// カテゴリ別商品一覧
Route::get('/product/category/{id}', 'user\product\CategoryController@category')->name('category');
// お知らせ一覧
Route::get('/notification/list', 'user\notification\NotificationController@listView')->name('notification');
// お知らせ詳細
Route::get('/notification/detail/{id}', 'user\notification\NotificationController@detailView')->name('notification.detail');


// 管理画面
Route::middleware(['AdminMiddleware'])->group(function(){
  Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
    Route::get('/', 'admin\AdminController@index')->name('index');
    // 商品登録
    Route::get('/product/add', 'admin\product\ProductController@addView')->name('product.add');
    Route::post('/product/add', 'admin\product\ProductController@add')->name('product.add');
    // 商品一覧
    Route::get('/product/list', 'admin\product\ProductListController@listView')->name('product.list');
    Route::get('/product/delete/{id}', 'admin\product\ProductListController@listDelete')->name('product.delete');
    // 商品詳細
    Route::get('/product/detail/{id}', 'admin\product\ProductDetailController@detailView')->name('product.detail');
    Route::post('/product/detail/{id}', 'admin\product\ProductDetailController@update')->name('product.update');
    // お知らせ登録
    Route::get('/notification/add', 'admin\notification\NotificationController@addView')->name('notification.add');
    Route::post('/notification/add', 'admin\notification\NotificationController@add')->name('notification.add');
    // お知らせ一覧
    Route::get('/notification/list', 'admin\notification\NotificationListController@listView')->name('notification.list');
    Route::get('/notification/delete/{id}', 'admin\notification\NotificationListController@listDelete')->name('notification.delete');
    // お知らせ詳細
    Route::get('/notification/detail/{id}', 'admin\notification\NotificationDetailController@detailView')->name('notification.detail');
    Route::post('/notification/detail/{id}', 'admin\notification\NotificationDetailController@update')->name('notification.update');
  });
});
