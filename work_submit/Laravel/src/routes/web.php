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
Route::group(['middleware' => 'admin', 'prefix' => '/admin', 'as' => 'admin.'], function () {
    // 管理者トップページ
    Route::get('/', 'admin\AdminController@index')->name('index');

    // 商品関連
    Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
    Route::post('/product/store', 'admin\ProductController@store')->name('product.store');
    Route::get('/product/list', 'admin\ProductController@list')->name('product.list');
    Route::get('/product/detail/{id}', 'admin\ProductController@showDetail')->name('product.detail');
    Route::post('/product/update', 'admin\ProductController@update')->name('product.update');
    Route::post('/product/delete/{id}', 'admin\ProductController@delete')->name('product.delete');
    
    // お知らせ関連
    Route::get('/notification/add', 'admin\NotificationController@add')->name('notification.add');
    Route::post('/notification/register', 'admin\NotificationController@register')->name('notification.register');
    Route::get('/notification/list', 'admin\NotificationController@list')->name('notification.list');
    Route::get('/notification/detail/{id}', 'admin\NotificationController@showDetail')->name('notification.detail');
    Route::post('/notification/update', 'admin\NotificationController@update')->name('notification.update');
    Route::post('/notification/delete/{id}', 'admin\NotificationController@delete')->name('notification.delete');
});

// ユーザー画面
Route::group(['prefix' => '/user', 'as' => 'user.'], function () {
    // 一般ユーザートップページ
    Route::get('/', 'user\UserController@top')->name('top');

    // ログイン機能
    Route::get('/login', 'LoginController@showLoginForm')->name('login');
    Route::post('/login', 'LoginController@login');
    Route::post('/logout', 'LoginController@logout')->name('logout');

    // 商品関連
    Route::get('/product/list', 'user\UserController@list')->name('product.list');
    Route::get('/product/detail/{id}', 'user\UserController@showProductDetail')->name('product.detail');
    Route::post('/product/detail/favorite', 'user\FavoriteController@favorite')->name('product.favorite');
    Route::get('/product/category/{category}', 'user\UserController@category')->name('product.category');

    // お知らせ関連
    Route::get('/notification/list', 'user\UserController@list')->name('notification.list');
    Route::get('/notification/detail/{id}', 'user\UserController@showNotificationDetail')->name('notification.detail');

    // 会員登録関連
    Route::get('/registration/index', 'user\RegistrationController@index')->name('registration.index');
    Route::post('/registration/confirm', 'user\RegistrationController@confirm')->name('registration.confirm');
    Route::post('/registration/completed', 'user\RegistrationController@completed')->name('registration.completed');
});
