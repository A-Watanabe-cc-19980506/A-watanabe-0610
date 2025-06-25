<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserController\admin\AdminController;
use App\Http\Controllers\UserController\admin\ProductController;


// 管理画面 枠内全てにadmin
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/index', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
  // 商品一覧
  Route::get('/product/list', 'admin\ProductController@list')->name('product.list');  
  // お知らせ登録
  Route::get('/notice/add', 'admin\NoticeController@add')->name('notice.add');
  // お知らせ一覧
  Route::get('/notice/list', 'admin\NoticeController@list')->name('notice.list');

});

Route::get('/login', 'UserController@showlogin')->name('showlogin');
Route::post('/login', 'UserController@login')->name('login');
Route::get('/logout', 'UserController@showlogout')->name('logout');
Route::get('/register', 'UserController@register')->name('register');
Route::post('/confirm', 'UserController@confirm')->name('confirm');
Route::post('/completed', 'UserController@completed')->name('completed');

Route::get('/top', 'TopController@top')->name('top');


//hand_on_1(Blade)
// Route::get('/', function () {
//  return view('hand_on/loop');
// });

//hand_on_2(Controller)
// use App\Http\Controllers\hand_on\TryController;

// Route::match(['get', 'post'], '/try', [TryController::class, 'handleRequest']);

//hand_on_3(Controller)
// use App\Http\Controllers\hand_on\SampleController;

// Route::get('/sample', [SampleController::class, 'show']);
