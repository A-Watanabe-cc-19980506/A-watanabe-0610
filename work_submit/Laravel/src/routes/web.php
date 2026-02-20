<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\UserController;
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
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

Route::get('/',[UserController::class,'user']) -> name('user');

Route::get('/login',[LoginController::class,'showLogin']) -> name('showlogin');

Route::post('/login',[LoginController::class,'login']) -> name('login');

Route::post('/logout',[LoginController::class,'logout']) -> name('logout');

Route::get('/register',[RegisterController::class,'showRegister']) -> name('register.form');

Route::post('/register',[RegisterController::class,'back']) -> name('register.back');

Route::post('/confirm',[RegisterController::class,'confirm']) -> name('register.confirm');

Route::post('/complete',[RegisterController::class,'complete']) -> name('register.complete');

Route::get('/user',[UserController::class,'info']) -> name('info');
