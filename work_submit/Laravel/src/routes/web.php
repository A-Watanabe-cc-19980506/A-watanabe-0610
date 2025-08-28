<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;
use App\Models\Product;
use PHPUnit\Framework\Error\Notification;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ユーザーのトップ画面

Route::get('/', [HomeController::class, 'index'])->name('home');

// 管理画面グループ
Route::prefix('admin')->as('admin.')->middleware('admin')->group(function () {
    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // 商品
    Route::resource('product', ProductController::class);

    // お知らせ
    Route::resource('notification', NotificationController::class);
    
});


// 登録画面表示
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');

// 登録処理（フォーム送信）
Route::post('register', [RegisterController::class, 'register']);

//　登録確認
Route::post('register/confirm', [RegisterController::class, 'confirm'])->name('confirm');

// 会員登録完了処理
Route::post('register/complete', [RegisterController::class, 'complete'])->name('complete');
Route::get('register/complete', [RegisterController::class, 'completeSuccess'])->name('register.completeSuccess');

// ログイン画面表示
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');

// ログイン処理（フォーム送信）
Route::post('login', [LoginController::class, 'login']);

// ログアウト
Route::post('logout', [LoginController::class, 'logout'])->name('logout');