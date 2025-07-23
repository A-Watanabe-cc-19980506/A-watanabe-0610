<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

// ログイン
Route::get('/admin/login', [LoginController::class, 'login'])->name('login');
// ログイン処理
Route::post('/admin/login', [LoginController::class, 'authenticate'])->name('login.post');
// ログアウト
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('logout');

// 登録関連
Route::get('/admin/register', [RegisterController::class, 'register'])->name('register');
Route::post('/admin/register/confirm', [RegisterController::class, 'confirm'])->name('confirm');
Route::post('/admin/register/complete', [RegisterController::class, 'complete'])->name('complete');

//ユーザー画面（トップページ）
Route::get('/admin/top', [UserController::class, 'user'])->name('user');



// 確認画面から登録画面へ戻る
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');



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
