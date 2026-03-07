<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NoticeController;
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
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => 'admin',], function(){
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');

  Route::resource('products', ProductController::class)->except(['show']);

  Route::resource('notices', NoticeController::class)->except(['show']);
});




Route::get('/',[UserController::class,'user']) -> name('top');

Route::get('/login',[LoginController::class,'showLogin']) -> name('showlogin');

Route::post('/login',[LoginController::class,'login']) -> name('login');

Route::post('/logout',[LoginController::class,'logout']) -> name('logout');

Route::get('/register',[RegisterController::class,'showRegister']) -> name('register.form');

Route::post('/register',[RegisterController::class,'back']) -> name('register.back');

Route::post('/confirm',[RegisterController::class,'confirm']) -> name('register.confirm');

Route::post('/complete',[RegisterController::class,'complete']) -> name('register.complete');

Route::get('/user',[UserController::class,'info']) -> name('info');
