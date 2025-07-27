<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\loginController;
use App\Http\Controllers\registerController;
use App\Http\Controllers\userController;

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

// ログイン
Route::get('/login', [loginController::class, 'login'])->name('login');
// ログイン処理
Route::post('/login', [loginController::class, 'authenticate'])->name('login.post');
// ログアウト
Route::post('/logout', [loginController::class, 'logout'])->name('logout');

// 登録関連
Route::get('/register', [registerController::class, 'register'])->name('register');
Route::post('/register/confirm', [registerController::class, 'confirm'])->name('confirm');
Route::post('/register/complete', [registerController::class, 'complete'])->name('complete');

//ユーザー画面（トップページ）
Route::get('/top', [userController::class, 'user'])->name('user');



// 確認画面から登録画面へ戻る
Route::post('/register/back', [registerController::class, 'back'])->name('register.back');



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
