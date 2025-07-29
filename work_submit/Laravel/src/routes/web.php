<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // HomeControllerをインポート
use App\Http\Controllers\AuthController; // AuthControllerをインポート
use App\Http\Controllers\Admin\AdminController; // AdminControllerをインポート
use App\Http\Controllers\Admin\ProductController; // ProductControllerをインポート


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

// ユーザーのトップ画面
Route::get('/', [HomeController::class, 'index'])->name('home');

// 公開されている商品一覧
Route::get('/products', [AdminController::class, 'index'])->name('products.index');


// 認証関連のルート
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/confirm', [AuthController::class, 'confirm'])->name('confirm');
Route::post('/complete', [AuthController::class, 'complete'])->name('complete');


// 管理画面グループ
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');
  // 商品登録画面
  Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
});
