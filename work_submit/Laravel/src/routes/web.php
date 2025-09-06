<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\FavoriteController;
use App\Models\Product;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ユーザーのトップ画面

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');



// カテゴリ別一覧
Route::get('/product/category/{id}', [ProductController::class, 'category'])->name('product.category');

Route::get('/notification/index', [NotificationController::class, 'index'])->name('notification.index');
Route::get('/notification/{notification}', [NotificationController::class, 'show'])->name('notification.show');

Route::middleware(['auth'])->group(function () {
  // お気に入りに追加
  Route::post('/favorites/{id}', [FavoriteController::class, 'store'])->name('favorites.store');

  // お気に入りから削除
  Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

});

// 管理画面グループ
Route::prefix('admin')->as('admin.')->middleware('admin')->group(function () {
    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // 商品
    Route::resource('product', AdminProductController::class);

    // お知らせ
    Route::resource('notification', AdminNotificationController::class);
    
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