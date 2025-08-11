<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FavoriteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.','middleware' => ['auth', 'is_admin'],
], function ()
{
  // 管理者なら管理者画面へ
  Route::get('/', [AdminController::class, 'index'])->name('index');

  Route::resource('product', AdminProductController::class);
  Route::resource('notification', AdminNotificationController::class);
});

// 登録画面
Route::get('/register', [RegisterController::class, 'register'])->name('register');
// 確認画面
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('confirm');
// 完了画面
Route::post('/register/complete',[RegisterController::class, 'complete']
)->name('complete');

// ログイン
Route::get('/login', [LoginController::class, 'login'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'login_go'])->name('login_go');
// ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// ログアウト画面
Route::get('/logout', [LoginController::class, 'logout_show'])->name('logout.show');

// top画面
Route::get('/', [TopController::class, 'top'])->name('top');
// 詳細
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
// カテゴリー
Route::get('/category/{id}', [CategoryController::class, 'show'])->name('category.show');
// お知らせ一覧
Route::get('/notification/list', [NotificationController::class, 'list'])->name('notification.list');
// お知らせ詳細
Route::get('/notification/{id}', [NotificationController::class, 'show'])->name('notification.show');
// お気に入り
Route::middleware(['auth'])->group(function () {
Route::post('/favorite/{id}', [FavoriteController::class, 'add'])->name('favorites.add');
Route::delete('/favorite/{id}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});