<?php

use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\UserProductController;
use App\Http\Controllers\UserNotificationController;
use App\Models\Notification;
use App\Http\Controllers\CategoryController;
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

//トップ画面
Route::get('/', [TopController::class,'index'])->name('index');
//商品詳細画面
Route::get('/product/details/{product_id}', [UserProductController::class,'details'])->name('details');
//お気に入り登録
Route::post('/favorite/{product_id}', [FavoriteController::class, 'store'])->name('favorite.store');
//お気に入り削除
Route::delete('/favorite/{product_id}', [FavoriteController::class, 'destroy'])->name('favorite.destroy');
//カテゴリ画面
Route::get('/product/category/{category}',[CategoryController::class, 'category'])->name('category');
//お知らせ一覧
Route::get('/notice/list',[UserNotificationController::class,'list'])->name('list');
//お知らせ詳細
Route::get('/notice/details/{Notification_id}',[UserNotificationController::class,'details'])->name('Notification.details');
