<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\User\UserController;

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


// ユーザー画面
Route::get('/',[ControllerUser::class,'top']);

// 会員登録フォーム
Route::get('/register',[RegisterController::class,'showRegister']) -> name('register.form');
// 確認画面
Route::post('/register/confirm',[RegisterController::class,'confirm']) -> name('register.confirm');
// 戻る
Route::post('/register/back',[RegisterController::class,'back']) -> name('register.back');
// 登録完了
Route::post('/register/complete',[RegisterController::class,'complete']) -> name('register.complete');

// ログイン画面
Route::get('/login',[LoginController::class,'showLogin']) -> name('showlogin');
// ログイン認証
Route::post('/login',[LoginController::class,'login']) -> name('login');
// ログアウト
Route::post('/logout',[LoginController::class,'logout']);   