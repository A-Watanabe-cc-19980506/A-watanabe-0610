<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;
//トップ画面
Route::get('/', [HomeController::class, 'home'])->name('home');

//ログイン
Route::get('/login', [LoginController::class, 'loginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// 入力フォーム
Route::get('/register', [RegisterController::class, 'register'])->name('register');

// 確認画面
Route::post('/confirm', [RegisterController::class, 'confirm'])->name('confirm');
// 完了
Route::post('/complete', [RegisterController::class, 'complete'])->name('complete');

//ログアウト
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/logout-re', function () {
  return view('user.logout_re');
})->name('logout.re');

//管理画面
Route::prefix('admin')->middleware(['auth', 'is_admin'])->name('admin.')->group(function () {
  Route::get('/', [AdminController::class, 'index'])->name('index');
  Route::resource('product', ProductController::class);
  Route::resource('notification', NotificationController::class);
});
