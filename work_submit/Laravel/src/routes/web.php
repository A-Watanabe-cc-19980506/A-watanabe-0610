<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController; 
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\User\HomeController;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => 'admin'], function(){
    Route::get('/', 'admin\AdminController@index')->name('index');
});

// 商品登録画面を表示
Route::get('/admin/product/add', [App\Http\Controllers\Admin\ProductController::class, 'add'])->name('admin.product.add');
// 商品登録処理
Route::post('/admin/product/add', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('admin.product.store');

// 会員登録画面表示
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
// 「戻る」
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');
//会員登録フォームから確認画面へ
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
//確認画面から会員登録完了画面へ
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
//登録完了画面からログイン画面へ
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
//ログイン実行
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
//ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('login.out');

//  /home を「ユーザー用ホーム画面」に
Route::get('/', [HomeController::class, 'index'])->name('user.home');
