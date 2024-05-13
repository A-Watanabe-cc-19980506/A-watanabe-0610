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


// ログイン機能
Route::get('login', 'LoginController@showLoginForm')->name('login');
Route::post('login', 'LoginController@login');
Route::post('logout', 'LoginController@logout')->name('logout');

// 管理画面
Route::group(['prefix' => '/admin', 'middleware' => ['auth', 'admin'], 'as' => 'admin.'], function () {
    // 管理者トップページ
    Route::get('/', 'admin\AdminController@index')->name('index');
    
    // 商品関連
    Route::prefix('product')->group(function () {
        // 商品追加ページ
        Route::get('add', 'admin\ProductController@add')->name('product.add');
        // 商品追加処理
        Route::post('add/store', 'admin\ProductController@store')->name('product.store');
        // 商品一覧ページ
        Route::get('list', 'admin\ProductController@list')->name('product.list');
        // 商品詳細ページ
        Route::get('detail/{id}', 'admin\ProductController@showDetail')->name('product.detail');
        // 商品更新処理
        Route::post('detail/update', 'admin\ProductController@update')->name('product.update');
        // 商品削除処理
        Route::post('delete/{id}', 'admin\ProductController@delete')->name('product.delete');
    });

    // お知らせ関連
    Route::prefix('notification')->group(function () {
        // お知らせ追加ページ
        Route::get('add', 'admin\NotificationController@add')->name('notification.add');
        // お知らせ登録処理
        Route::post('register', 'admin\NotificationController@register')->name('notification.register');
        // お知らせ一覧ページ
        Route::get('list', 'admin\NotificationController@list')->name('notification.list');
        // お知らせ詳細ページ
        Route::get('{id}', 'admin\NotificationController@showDetail')->name('notification.detail');
        // お知らせ更新処理
        Route::post('detail/update', 'admin\NotificationController@update')->name('notification.update');
        // お知らせ削除処理
        Route::post('delete/{id}', 'admin\NotificationController@delete')->name('notification.delete');
    });
});

// ユーザー画面
Route::group(['prefix' => '/user', 'as' => 'user.'], function () {
    // 一般ユーザートップページ
    Route::get('', 'user\UserController@top')->name('top');
    
    // 商品関連
    Route::prefix('product')->group(function () {
        // 商品一覧ページ
        Route::get('list', 'user\UserController@list')->name('list');
        // 商品詳細ページ
        Route::get('detail/{id}', 'user\UserController@showProductDetail')->name('product.detail');
        // お気に入り登録処理
        Route::post('detail/favorite', 'user\FavoriteController@favorite')->name('favorite');
        // カテゴリ別ページ
        Route::get('category/{category}', 'user\UserController@category')->name('product.category');
    });
    
    // お知らせ関連
    Route::prefix('notification')->group(function () {
        // お知らせ一覧ページ
        Route::get('list', 'user\UserController@list')->name('notification.list');
        // お知らせ詳細ページ
        Route::get('detail/{id}', 'user\UserController@showNotificationDetail')->name('notification.detail');
    });
    
    // 会員登録関連
    Route::prefix('registration')->group(function () {
        // 会員登録ページ
        Route::get('index', 'registration\RegistrationController@index')->name('registration.index');
        // 会員登録確認処理
        Route::post('confirm', 'registration\RegistrationController@confirm')->name('registration.confirm');
        // 会員登録完了処理
        Route::post('completed', 'registration\RegistrationController@completed')->name('registration.completed');
    });
});