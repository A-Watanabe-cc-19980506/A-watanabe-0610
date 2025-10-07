<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\UserArea\UserProductController;
use App\Http\Controllers\UserArea\FavoriteController;
use App\Http\Controllers\UserArea\CategoryController;
use App\Http\Controllers\UserArea\UserNotificationController;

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

/*
|--------------------------------------------------------------------------
| 管理画面の機能
|--------------------------------------------------------------------------
*/

// 管理画面
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'admin'], function () {
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');

  // 商品登録（管理画面用）
  Route::resource('products', ProductController::class)
    ->parameters(['products' => 'product'])
    ->except(['show']);

  // お知らせ（管理画面用）
  Route::resource('notifications', NotificationController::class)
    ->parameters(['notifications' => 'notification'])
    ->except(['show']);

});


/*
|--------------------------------------------------------------------------
| ユーザー機能
|--------------------------------------------------------------------------
*/

// ユーザー画面トップ
Route::get('/', [UserProductController::class, 'index'])->name('user.top');

// 商品詳細ページ
Route::get('/products/{product}', [UserProductController::class, 'show'])->name('products.show');

// お気に入り登録
Route::post('/products/{product}/favorite', [FavoriteController::class, 'store'])->name('products.favorite.store');

// お気に入り解除
Route::delete('/products/{product}/favorite', [FavoriteController::class, 'destroy'])->name('products.favorite.destroy');

// カテゴリー一覧
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// お知らせ一覧
Route::get('/notifications', [UserNotificationController::class, 'index'])->name('notifications.index');

// お知らせ詳細
Route::get('/notifications/{notification}', [UserNotificationController::class, 'show'])->name('notifications.show');



/*
|--------------------------------------------------------------------------
| ログイン・ログアウト機能
|--------------------------------------------------------------------------
*/

// ログイン画面の表示
Route::get('/login', [LoginController::class, 'show'])->name('login');
// ログイン認証
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.auth');

// ログアウト画面の表示
Route::get('/logout', function () {
  return view('auth.logout');
})->name('logout.form');

// ログアウト処理
Route::post('/logout', [LoginController::class, 'logout'])->name('logout.exec');



// -----------------------------
// 会員登録機能
// -----------------------------


// 登録フォームの表示
Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
// 確認画面への処理
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');

// 登録完了処理
Route::post('/register/complete', [RegisterController::class, 'store'])->name('register.complete');
