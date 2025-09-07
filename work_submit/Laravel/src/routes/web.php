<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;

/*
|--------------------------------------------------------------------------
| 一般ユーザー向けのルート（誰でもアクセスできる）
|--------------------------------------------------------------------------
*/

// ログイン画面
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 会員登録画面
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register.show');
Route::post('/register', [RegisterController::class, 'confirm'])->name('register.confirm'); // 確認画面へ
Route::post('/register/create', [RegisterController::class, 'create'])->name('register.create'); // 登録処理
Route::get('/register/complete', [RegisterController::class, 'complete'])->name('register.complete'); // 完了画面


/*
|--------------------------------------------------------------------------
| ログイン済みユーザー向けのルート（認証が必要）
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // 【修正】ユーザーのトップページ（旧ダッシュボード）
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    // ログアウト処理
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});


/*
|--------------------------------------------------------------------------
| 管理者向けのルート（管理者権限が必要）
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin']], function () {
    // 【修正】管理画面トップ（コントローラーは既存のAdminControllerを使用）
    Route::get('/', [AdminController::class, 'index'])->name('index');
    // 商品登録画面
    Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
});