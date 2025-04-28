<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

//読み込み
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ProductController;

//管理画面
Route::prefix('admin')->name('admin.')->group(function () {
    //トップページ
    Route::get('/', [\App\Http\Controllers\Admin\AdminController::class, 'index'])->name('index');
    // 商品追加画面
    Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
    //商品追加フォーム送信
    Route::post('/product/add', [ProductController::class, 'store']);
    //商品一覧表示
    Route::get('/product/list', [ProductController::class, 'list'])->name('product.list');
    //詳細ページ
    Route::get('/product/detail/{id}', [ProductController::class, 'detail'])->name('product.detail');
    //削除
    Route::get('/product/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');
    //更新
    Route::post('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
});

// ログイン
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});

//ログアウト
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/home');
})->name('logout');

//会員登録
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');
Route::post('/register/submit', [RegisterController::class, 'submit'])->name('register.submit');
Route::get('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

// 通知
Route::get('/notification', [NotificationController::class, 'index'])->name('notification');

// ログイン後のホーム
//Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
//});
