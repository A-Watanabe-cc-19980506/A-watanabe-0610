<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;

// 管理画面
Route::group([
    'prefix' => 'admin',
    'as' => 'admin.',
    'middleware' => ['admin']
], function () {

    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // 商品登録画面
    // Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');

    // resourceまとめる
    Route::resource(
        'products', ProductController::class);
        //->names('products')->only(['create','store','index','show','update','destroy']);

    Route::resource(
        'notifications', NotificationController::class,);
    //->names('notifications')->only(['create','store','index','show','update','destroy']);
});

//ゲストトップ
Route::get('/', [TopController::class, 'toppage'])->name ('guest.top');
//会員トップページ
Route::get('/members/top', 
[TopController::class, 'members_top'])->name ('members.top');

//ログインページ
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
//ログイン処理
Route::post('/login',  [AuthController::class, 'login'])->name('login.submit');
// ログアウト機能
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// 会員登録
//入力画面
Route::get('/registration', [RegistrationController::class, 'showRegister'])->name ('registration');
Route::post('/registration',[RegistrationController::class, 'showRegister']);
//確認画面
Route::post('/confirm', [RegistrationController::class, 'confirm'])->name ('confirm');
//完了画面
Route::post('/complete', [RegistrationController::class, 'complete'])->name ('complete');

