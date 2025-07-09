<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserController\admin\AdminController;
use App\Http\Controllers\UserController\admin\ProductController;
use PhpParser\Builder\Function_;


// 管理画面 枠内全てにadmin
Route::group(['middleware' => ['authority']], function () {
  Route::group(['prefix' => '/admin', 'as' => 'admin.'], function () { // 管理画面トップ
    Route::get('/', 'admin\AdminController@index')->name('admin');
  });
});
Route::get('/login', 'UserController@showlogin')->name('showlogin');
Route::post('/login', 'UserController@login')->name('login');
Route::get('/logout', 'UserController@showlogout')->name('logout');
Route::get('/register', 'UserController@register')->name('register');
Route::post('/confirm', 'UserController@confirm')->name('confirm');
Route::post('/completed', 'UserController@completed')->name('completed');

Route::get('/', 'TopController@top')->name('top');
