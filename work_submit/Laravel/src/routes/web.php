<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use GuzzleHttp\Middleware;

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin']], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

// ログイン
Route::get('/login', [LoginController::class, 'login'])->name('login.form');
// ログイン処理
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
// ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 登録関連
Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

//ユーザー画面（トップページ）
Route::get('/', [UserController::class, 'user'])->name('top');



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
