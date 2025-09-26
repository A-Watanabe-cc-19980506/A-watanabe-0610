<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NoticeController;

// ==== Front Controllers ====
use App\Http\Controllers\Front\ProductController as FrontProductController;
use App\Http\Controllers\Front\NoticeController as FrontNoticeController;
use App\Http\Controllers\Front\FavoriteController as FrontFavoriteController;
use App\Http\Controllers\Front\CategoryController as FrontCategoryController;

// ログイン
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// 会員登録フロー（未ログインのみ）
Route::middleware('guest')->group(function () {
  Route::get('/register', [RegisterController::class, 'showRegister'])->name('register.show');
  Route::post('/register', [RegisterController::class, 'confirm'])->name('register.confirm');
  Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete'); // 確認→完了（登録処理＋完了画面表示）
  Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back'); // 確認→戻る（old入力を戻す：パスワードはクリア）
});

// ユーザートップ（未ログインでもOK）
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// ====== Front（ユーザー向け） ======
// 商品一覧（お気に入り・カテゴリ一覧を含む初回一括取得）
Route::get('/products', [FrontProductController::class, 'index'])->name('front.products.index');
// 商品詳細
Route::get('/products/{product}', [FrontProductController::class, 'show'])->name('front.products.show');
// お気に入り登録/解除（非同期・要ログイン）
Route::middleware('auth')->group(function () {
  Route::post('/favorites/{product}',  [FrontFavoriteController::class, 'store'])->name('front.favorites.store');
  Route::delete('/favorites/{product}', [FrontFavoriteController::class, 'destroy'])->name('front.favorites.destroy');
});
// カテゴリ別商品一覧
Route::get('/categories/{category}', [FrontCategoryController::class, 'show'])->name('front.categories.show');
// お知らせ（公開期間内のみ表示はController側で実装）
Route::get('/notices', [FrontNoticeController::class, 'index'])->name('front.notices.index');
Route::get('/notices/{notice}', [FrontNoticeController::class, 'show'])->name('front.notices.show');

// ログアウト（ログイン済のみ）
Route::middleware('auth')->group(function () {
  Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// ====== 管理者 ======
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
  Route::get('/', [AdminController::class, 'index'])->name('index');

  // 商品／お知らせ（どちらも「詳細は編集に統合」で show を除外）
  Route::resource('products', ProductController::class)->except(['show']);
  Route::resource('notices',  NoticeController::class)->except(['show']);
});
