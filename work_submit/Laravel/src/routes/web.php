<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SignUpController;
use App\Http\Controllers\UserController;
//use App\Http\Controllers\admin\AdminController;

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
  Route::get('/', 'admin\AdminController@index')->name('index')->middleware('admin');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

//画面トップ
Route::get('/home', 'UserController@index')->name('home');/*->middleware('auth');*/

Route::get('/user', function () {
  return "テスト";
});

/*パスgetアクセス→コントローラーのアクション呼ぶ*/
Route::get('/test', [TestController::class, 'input']);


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


