<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;
use GuzzleHttp\Middleware;
use Illuminate\Notifications\Notification;

// 管理画面
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function(){
  Route::get('/', [AdminController::class, 'index'])->name('index');
});

Route::prefix('admin')
     ->name('admin.')
     ->middleware(['auth','admin'])
     ->group(function (){
        Route::resource('product', ProductController::class);
        Route::resource('notification', NotificationController::class);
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
