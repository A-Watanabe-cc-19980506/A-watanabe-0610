<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\RegisterController; 
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\admin\NotificationController;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.' ,'middleware' => 'admin'], function(){
    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // 商品管理
    Route::resource('products', ProductController::class);

    // お知らせ管理
    Route::resource('notifications', NotificationController::class);
});

// 会員登録画面
Route::get('/register', [RegisterController::class, 'index'])->name('register.index');

// 確認画面
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');

// 戻る処理
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');

// 完了画面
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

// ログイン画面
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');

// ログイン処理
Route::post('/login', [LoginController::class, 'login'])->name('login');

// 一般ユーザー用のページ
Route::get('/', [UserController::class, 'index'])->name('user.index')->middleware('auth');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 未ログイン用トップ画面
Route::get('/top', [UserController::class, 'index'])->name('top');

Route::get('/product/{product}', [UserController::class, 'show'])
    ->name('product.show');

Route::post('/favorite/toggle', [FavoriteController::class, 'toggle'])
    ->middleware('auth');

Route::get('/category/{category}', [UserController::class, 'category'])
     ->name('user.category');

// ユーザー画面：お知らせ一覧
Route::get('/notification', [NoticeController::class, 'index'])
     ->name('user.notice.index');
// ユーザー画面：お知らせ詳細
Route::get('/notification/detail/{id}', [NoticeController::class, 'show'])
      ->name('user.notice.show');