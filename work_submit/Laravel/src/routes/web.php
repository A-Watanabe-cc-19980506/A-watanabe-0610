<?php

use App\Models\Notification;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\admin\NoticeController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use PhpParser\Builder\Function_;


// 管理画面 枠内全てにadmin
Route::group(['middleware' => 'authority', 'prefix' => '/admin', 'as' => 'admin.'], function () {
    // 管理画面トップ
    Route::get('/', [AdminController::class,'index'])->name('index');
    // 商品登録画面
    Route::resource('product', ProductController::class);
    //お知らせ登録画面
    Route::resource('notice', NoticeController::class);
  });

Route::get('/login', [UserController::class,'showlogin'])->name('showlogin');
Route::post('/login', [UserController::class,'login'])->name('login');
Route::get('/logout', [UserController::class,'showlogout'])->name('logout');
Route::get('/register', [UserController::class,'register'])->name('register');
Route::post('/confirm', [UserController::class,'confirm'])->name('confirm');
Route::post('/completed', [UserController::class,'completed'])->name('completed');

Route::get('/', [TopController::class,'top'])->name('top');
