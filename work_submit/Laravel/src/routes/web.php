<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\user\UserController;
use App\Http\Controllers\user\ProductController as UserProductController;
use App\Http\Controllers\user\NotificationController as UserNotificationController;
use App\Http\Controllers\user\CategoryController;
use App\Http\Controllers\user\FavoriteController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;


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
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin']], function () {
    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');
    // 商品リソースコントローラー
    Route::resource('products', AdminProductController::class);
    // お知らせリソースコントローラー
    Route::resource('notifications', AdminNotificationController::class);
});

// 一般ユーザー画面
Route::group(['as' => 'user.'], function () {
    // 一般ユーザー画面トップ
    Route::get('/', [UserController::class, 'index'])->name('index');

    // 商品詳細画面
    Route::get('/products/{product}', [UserProductController::class, 'show'])->name('products.show');

    // お気に入り登録 (認証必要)
    Route::post('/products/{product}/favorite', [FavoriteController::class, 'store'])
        ->middleware('auth')
        ->name('favorites.store');

    // お気に入り解除 (認証必要)
    Route::delete('/products/{product}/favorite', [FavoriteController::class, 'destroy'])
        ->middleware('auth')
        ->name('favorites.destroy');

    // カテゴリ画面表示
    Route::get('/products/category/{category}', [CategoryController::class, 'show'])->name('categories.show');

    // お知らせ一覧画面画面
    Route::get('/notifications', [UserNotificationController::class, 'index'])->name('notifications.index');

    // お知らせ詳細画面
    Route::get('/notifications/{notification}', [UserNotificationController::class, 'show'])->name('notifications.show');
});

/*
|==========================================================================
| 会員登録・認証
|==========================================================================
*/
// 会員登録画面表示
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register.form');
// 確認処理・確認画面表示
Route::post('/register/comfirm', [RegisterController::class, 'postConfirm'])->name('register.confirm');
// 会員登録処理・完了画面表示
Route::post('/register/complete', [RegisterController::class, 'register'])->name('register.complete');

// ログイン画面表示
Route::get('/login', [LoginController::class, 'showLogin'])->name('login.form');
// ログイン処理
Route::post('/login', [LoginController::class, 'login'])->name('login');
// ログアウト処理
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
