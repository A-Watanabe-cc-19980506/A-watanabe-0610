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
  Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
  Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');
});

// ユーザートップ（未ログインでもOK）
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
// 互換用（任意）：/products に来たらトップへリダイレクト
Route::permanentRedirect('/products', '/');

// ====== Front（ユーザー向け） ======
// ※ 一覧はダッシュボードに統合済み（/ は dashboard）
// 商品詳細
Route::get('/products/{product}', [FrontProductController::class, 'show'])->name('front.products.show');
// お気に入り登録/解除（非同期・要ログイン）
Route::middleware('auth')->group(function () {
  Route::post('/favorites/{product}', [FrontFavoriteController::class, 'store'])->name('front.favorites.store');
  Route::delete('/favorites/{product}', [FrontFavoriteController::class, 'destroy'])->name('front.favorites.destroy');
});
// カテゴリ別商品一覧
Route::get('/categories/{category}', [FrontCategoryController::class, 'show'])->name('front.categories.show');
// お知らせ
Route::get('/notices', [FrontNoticeController::class, 'index'])->name('front.notices.index');
Route::get('/notices/{notice}', [FrontNoticeController::class, 'show'])->name('front.notices.show');

// ログアウト（ログイン済のみ）
Route::middleware('auth')->group(function () {
  Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// ====== 管理者 ======
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
  Route::get('/', [AdminController::class, 'index'])->name('index');
  Route::resource('products', ProductController::class)->except(['show']);
  Route::resource('notices', NoticeController::class)->except(['show']);
});
