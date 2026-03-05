<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;
use App\Http\Controllers\User\ProductsController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\NoticeController;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', [AdminController::class,'index'])->name('index'); 

  // 商品管理
  Route::resource('products',ProductController::class);

  // お知らせ一覧
  Route::resource('notifications',NotificationController::class);
});


// ユーザー画面
Route::get('/',[UserController::class,'index']) -> name('user');

// ログイン後
// Route::get('/top',[UserController::class,'top']) -> name('top');

// 会員登録フォーム
Route::get('/register',[RegisterController::class,'showRegister']) -> name('register.form');

Route::post('/register',[RegisterController::class,'back']) -> name('register.back');
// 確認画面
Route::post('/confirm',[RegisterController::class,'confirm']) -> name('register.confirm');


// 登録完了
Route::post('/complete',[RegisterController::class,'complete']) -> name('register.complete');

// ログイン画面
Route::get('/login',[LoginController::class,'showLogin']) -> name('showlogin');
// ログイン認証
Route::post('/login',[LoginController::class,'login']) -> name('login');
// ログアウト
Route::post('/logout',[LoginController::class,'logout']) -> name('logout');


// 商品一覧
Route::get('/products/{product}', [ProductsController::class, 'show'])
    ->name('home.products.show');

// お気に入り
Route::post('/favorites/{product}', [FavoriteController::class, 'toggle'])
  ->middleware('auth')
  ->name('favorites.toggle');

// カテゴリー
Route::prefix('categories')->group(function (){
  route::get('/{category}',[CategoryController::class,'show'])
  ->name('category.show');
});


// お知らせ一覧
Route::get('/notifications',[NoticeController::class,'index'])->name('info.list');

// お知らせ詳細
Route::get('/notifications/{id}',[NoticeController::class,'show']) -> name('home.notifications.show');