<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\AdministratorController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;


//メインページ
Route::get('/', [MainController::class, 'main'])->name('main');

//ログイン
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
//ログアウト
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

//管理者ページ
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    //管理画面TOP
    Route::get('/', [AdminController::class, 'index'])->name('index');
    //商品登録・一覧
    Route::resource('products', ProductController::class)->except(['show']);
    //お知らせ登録・一覧
    Route::resource('notifications', NotificationController::class)->except(['show']);
});

//会員登録フロー
Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/confirm', [RegisterController::class, 'confirm'])->name('confirm');
Route::post('/complete', [RegisterController::class, 'complete'])->name('complete');