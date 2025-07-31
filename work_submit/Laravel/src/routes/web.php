<?php

use App\Models\Notice;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserController\admin\AdminController;
use App\Http\Controllers\UserController\admin\ProductController;
use PhpParser\Builder\Function_;


// 管理画面 枠内全てにadmin
Route::group(['middleware' => ['authority']], function () {
  Route::group(['prefix' => '/admin', 'as' => 'admin.'], function () {
    // 管理画面トップ
    Route::get('/', 'admin\AdminController@index')->name('admin');
    // 商品登録画面
    Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
    // 商品追加処理
    Route::post('/product/register', 'admin\ProductController@register')->name('product.register');
    // 商品一覧
    Route::get('/product/list', 'admin\ProductController@list')->name('product.list');
    //商品削除処理
    Route::delete('/product_destroy/{productId}', 'admin\ProductController@destroy')->name('product.destroy');
    //商品詳細画面
    Route::get('/product_Details/{productId}', 'admin\ProductController@details')->name('product.details');
    //商品更新処理
    Route::post('/product_update/{productId}', 'admin\ProductController@update')->name('product.update');

    //お知らせ登録画面
    Route::get('/notice/add', 'admin\NoticeController@add')->name('notice.add');
    //お知らせ登録処理
    Route::post('/notice/register', 'admin\NoticeController@register')->name('notice.register');
    // お知らせ一覧
    Route::get('/notice/list', 'admin\NoticeController@list')->name('notice.list');
    //お知らせ削除処理
    Route::delete('/notice_destroy/{notificationId}', 'admin\NoticeController@destroy')->name('notice.destroy');
    // お知らせ詳細画面
    Route::get('/notice_details/{notificationId}', 'admin\NoticeController@details')->name('notice.details');
    // お知らせ更新処理
    Route::post('/notice_update/{notificationId}', 'admin\NoticeController@update')->name('notice.update');
  });
});
Route::get('/login', 'UserController@showlogin')->name('showlogin');
Route::post('/login', 'UserController@login')->name('login');
Route::get('/logout', 'UserController@showlogout')->name('logout');
Route::get('/register', 'UserController@register')->name('register');
Route::post('/confirm', 'UserController@confirm')->name('confirm');
Route::post('/completed', 'UserController@completed')->name('completed');

Route::get('/', 'TopController@top')->name('top');
