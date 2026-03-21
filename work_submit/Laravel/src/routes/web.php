<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SampleController;
use App\Http\Controllers\AuthController;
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
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

Route::group(['prefix' => '/auth', 'as' => 'auth.'], function(){
  // ログイン画面
  Route::get('/login', [AuthController::class, 'login'])->name('login');
  // ログイン処理
  Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');


  // 登録画面
  Route::match(['get', 'post'], '/register', [AuthController::class, 'showRegister'])->name('register');
  Route::post('/register/confirm', [AuthController::class, 'confirm'])->name('register.confirm');
  Route::post('/register/complete', [AuthController::class, 'complete'])->name('register.complete');

  // ログアウト処理
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// 一般
Route::get('/user', function () {
    return view('user.index');
})->name('user.index');