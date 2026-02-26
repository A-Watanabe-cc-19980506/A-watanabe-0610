<?php

use App\Http\Controllers\CategoryController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\NotificationController;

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
Route::middleware(['admin', 'auth'])->group(function () {
  Route::group(['prefix' => '/admin', 'as' => 'admin.'], function () {
    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');
    // 商品登録画面
    Route::get('/product/add', [AdminProductController::class, 'add'])->name('product.add');
    //商品の登録・一覧・詳細・更新・削除
    Route::resource(
      'product',
      AdminProductController::class,
    );

    //おしらせ登録画面表示
    Route::get('/notification/add', [AdminNotificationController::class, 'add'])->name('notification.add');
    //お知らせの登録・一覧・詳細・更新・削除
    Route::resource(
      'notification',
      AdminNotificationController::class,
    );
  });
});

//トップページの表示
Route::get('/', [UserController::class, 'index'])->name('user.index');
//ログインページ表示
Route::get('/login', [LoginController::class, 'index'])->name('login');
//送信機能
Route::post('/login', [LoginController::class, 'login'])
  ->name('post.login');
// 会員登録入力画面
Route::get('/registration/index', [RegistrationController::class, 'create'])
  ->name('registration.index');
// 登録情報確認画面
Route::post('/registration/confirm', [RegistrationController::class, 'show'])
  ->name('registration.confirm');
// 登録完了画面
Route::post('/registration/completed', [RegistrationController::class, 'store'])
  ->name('registration.completed');
//ログアウト処理
Route::post('/logout', [LoginController::class, 'logout'])
  ->name('logout');

//商品詳細画面表示
Route::get('/products/{product}', [ProductController::class, 'show'])->name('product.show');
//お気に入り機能
Route::middleware(['auth'])->group(function () {
  //お気に入り追加
  Route::post('/favorites/{product}', [FavoriteController::class, 'store'])->name('favorite.store');
  //お気に入り削除
  Route::delete('/favorites/{product}', [FavoriteController::class, 'destroy'])->name('favorite.destroy');
});
//カテゴリー別の表示
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('category.show');
//おしらせリスト表示
Route::get('/notifications', [NotificationController::class, 'index'])->name('notification.index');
//おしらせ詳細の表示
Route::get('/notifications/{notification}', [NotificationController::class, 'show'])->name('notification.show');