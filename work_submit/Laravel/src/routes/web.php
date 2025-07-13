<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;

//トップ画面
Route::get('/', [HomeController::class, 'home'])->name('home');

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

//ログイン
Route::get('/login', [LoginController::class, 'loginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// 入力フォーム
Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// 確認画面
Route::post('/confirm', [RegisterController::class, 'confirm'])->name('confirm');
// 完了
 Route::post('/complete', [RegisterController::class, 'complete'])->name('complete');

//ホーム画面
Route::get('/home', [HomeController::class, 'home'])->name('home');
//管理者画面
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
//ログアウト
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
