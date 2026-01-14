<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\Admin\ProductController;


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
Route::group([
  'prefix' => 'admin',
  'as' => 'admin.',
  'middleware' => 'admin',
], function () {
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');
  // 商品登録画面
  Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
});


// ログイン・ログアウト用
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);


// 会員登録画面つなげる
Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register/confirm', [RegisterController::class, 'showConfirm']);
Route::post('/register/complete', [RegisterController::class, 'showComplete']);

// トップページ
Route::get('/', [UserController::class, 'index'])->name('user.index');
