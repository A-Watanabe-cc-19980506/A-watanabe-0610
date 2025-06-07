<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\NotificationController;

//管理画面
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    //トップページ
    Route::get('/', [AdminController::class, 'index'])->name('index');
    // 商品追加画面
    Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
    //商品追加処理
    Route::post('/product/add', [ProductController::class, 'store'])->name('product.store');
    //商品一覧表示
    Route::get('/product/list', [ProductController::class, 'list'])->name('product.list');
    //詳細ページ
    Route::get('/product/detail/{id}', [ProductController::class, 'detail'])->name('product.detail');
    //削除
    Route::get('/product/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');
    //更新
    Route::post('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');


    // お知らせ
    Route::get('news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('news/store', [NewsController::class, 'store'])->name('news.store');
    Route::get('news/list', [NewsController::class, 'index'])->name('news.list');
    Route::get('news/{id}', [NewsController::class, 'show'])->name('news.show');
    Route::delete('news/{id}', [NewsController::class, 'destroy'])->name('news.destroy');

    // 更新
    Route::resource('notification', NotificationController::class);
});

// ログイン
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

//ログアウト
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//会員登録
Route::match(['get', 'post'], '/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

// ログイン後のホーム
Route::get('/', [HomeController::class, 'index'])->name('home');


//Route::post('/admin/product/update/{id}', [App\Http\Controllers\admin\ProductController::class, 'update'])->name('admin.product.update');

