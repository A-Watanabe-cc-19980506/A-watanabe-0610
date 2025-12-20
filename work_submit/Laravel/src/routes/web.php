<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;



//登録
Route::get('/register', [RegisterController::class, 'showForm'])
  ->name('register.index');

Route::post('/register/confirm', [RegisterController::class, 'confirm'])
  ->name('register.confirm');

Route::post('/register/complete', [RegisterController::class, 'store'])
  ->name('register.store');



//ログイン
Route::get('/login', [AuthController::class, 'showLoginForm'])
  ->name('login');

Route::post('/login', [AuthController::class, 'login'])
  ->name('login.post');



//ログアウト
Route::post('/logout', [AuthController::class, 'logout'])
  ->name('logout');


//管理画面
Route::middleware('admin')
  ->prefix('admin')
  ->name('admin.')
  ->group(function () {

    //管理トップ
    Route::get('/', [AdminController::class, 'index'])
      ->name('index');

    
  });

//一般ユーザー画面
Route::get('/', [HomeController::class, 'index'])->name('home.index');
