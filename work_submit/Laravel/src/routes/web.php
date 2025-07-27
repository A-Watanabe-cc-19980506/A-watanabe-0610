<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;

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

  Route::resource('product', ProductController::class);
  Route::resource('notification', NotificationController::class);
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

Route::get('/', [AdminController::class, 'admin_top'])->name('top');