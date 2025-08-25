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

    // 商品一覧
    Route::get('/product/index', [ProductController::class, 'index'])->name('product.index');

    // 商品登録
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product/create', [ProductController::class, 'store'])->name('product.store');

    // 商品詳細
    Route::get('/product/detail/{id}', [ProductController::class, 'show'])->name('product.show');

    // 商品更新
    Route::put('/product/update', [ProductController::class, 'update'])->name('product.update');

    // 商品削除
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
    // お知らせ
    Route::get('/notification/index', [NotificationController::class, 'index'])->name('notification.index');

    // お知らせ登録
    Route::get('/notification/create', [NotificationController::class, 'create'])->name('notification.create');
    Route::post('/notification/create', [NotificationController::class, 'store'])->name('notification.store');

    // お知らせ詳細
    Route::get('/notification/detail/{id}', [NotificationController::class, 'show'])->name('notification.show');
    
    // お知らせ更新
    Route::put('/notification/update', [NotificationController::class, 'update'])->name('notification.update');

    // お知らせ削除処理
    Route::delete('/notification/{id}', [NotificationController::class, 'destroy'])->name('notification.destroy');
    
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