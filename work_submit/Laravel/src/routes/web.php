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

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});


// 登録画面たち
use App\Http\Controllers\RegisterController;

  // 登録画面
  Route::get('/register', [RegisterController::class, 'register'])->name('register');
  // 確認画面
Route::match(['get', 'post'],'/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
  // 完了画面
 Route::post('/register/complete',
 [RegisterController::class, 'complete'])->name('register.complete');

// userの登録
use App\Http\Controllers\UserController;

Route::get('/users', [UserController::class, 'index']);

// ログイン
use App\Http\Controllers\LoginController;

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'login_go'])->name('login_go');

// ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// マイページ
Route::get('/mypage', [LoginController::class, 'mypage'])->middleware('auth')->name('mypage');


// top画面
use App\Http\Controllers\TopController;

Route::get('/top', [TopController::class, 'top'])->name('top');

// Mypageにログイン
use App\Http\Controllers\MypageController;

Route::get('/mypage', [MypageController::class, 'mypage'])->middleware('auth')->name('mypage');

use App\Http\Controllers\admin\AdminController;

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
});

