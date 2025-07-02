<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\MypageController;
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
// 管理者なら管理者画面へ
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
});
// 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

// 登録画面
Route::get('/register', [RegisterController::class, 'register'])->name('register');
// 確認画面
Route::get('/register/confirm', [RegisterController::class, 'confirm'])->name('confirm');

Route::post('/register/confirm', [RegisterController::class, 'register_confirm'])->name('register.confirm');
// 完了画面
 Route::post('/register/complete',
 [RegisterController::class, 'complete'])->name('register.complete');

// userの登録
Route::get('/', [UserController::class, 'index']);

// ログイン
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'login_go'])->name('login_go');
// ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// top画面
Route::get('/', [TopController::class, 'top'])->name('top');

// Mypageにログイン
Route::get('/mypage', [MypageController::class, 'mypage'])->middleware('auth')->name('mypage');


