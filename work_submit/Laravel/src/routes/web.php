<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\AdministratorController;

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


//メインページ
Route::get('/',[MainController::class,'main'])->name('main');

//ログイン画面
Route::middleware('guest')->group(function(){
  Route::get('/login',[AuthController::class,'showLogin'])->name('login');
  Route::post('/login',[AuthController::class,'login']);
});
//ログアウト
Route::middleware('auth')->group(function(){
  Route::get('/logout',[AuthController::class, 'showLogout'])->name('logout_page');
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

//管理者ユーザーログイン
Route::middleware(['auth','is_admin'])->group(function(){
  Route::prefix('admin')->name('admin.')->group(function(){
    Route::get('/',[AdminController::class,'index'])->name('index');
    Route::get('/product/add',[ProductController::class,'add'])->name('product.add');
  });
});

//会員登録画面
Route::get('/register',[RegisterController::class,'register'])->name('register');
//確認画面
Route::post('/confirm',[RegisterController::class,'confirm'])->name('confirm');
//完了画面
Route::post('/complete',[RegisterController::class,'complete'])->name('complete');
