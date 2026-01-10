<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\admin\AdminController;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function () {
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});


// ログイン・ログアウト用
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// ログイン必須ページまとめ
Route::middleware('auth')->group(function () {

  Route::get('/dashboard', function () {
    return view('practice.dashboard');
  });

  Route::get('/secret', function () {
    return '秘密のページ';
  });
});


// 会員登録画面つなげる
Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register/confirm', [RegisterController::class, 'showConfirm']);
Route::post('/register/complete', [RegisterController::class, 'showComplete']);

// トップページ
Route::get('/', [UserController::class, 'index'])->name('user.index');

// 
Route::get('/admin', [AdminController::class, 'index'])
  ->middleware('admin');
