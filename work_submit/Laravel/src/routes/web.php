<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ConfirmController;
use App\Http\Controllers\CompleteController;
use App\Http\Controllers\TopController;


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
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function () {
  // 管理画面トップ
  Route::get('/index', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

// ログイン画面
Route::get('/login', [LoginController::class, 'showLoginForm']);
Route::post('/login', [LoginController::class, 'login'])->name('login');
// ログアウト
Route::get('/logout', function () {
  Auth::logout();
  request()->session()->invalidate();
  request()->session()->regenerateToken();
  return redirect('/top');
});
// 会員登録画面
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
// 確認画面
Route::match(['get', 'post'], '/confirm', [ConfirmController::class, 'showConfirmForm']);
Route::post('/confirm/decision', [ConfirmController::class, 'decision']);
// 完了画面
Route::get('/complete', [CompleteController::class, 'showCompleteForm'])->name('complete');
// TOP画面
Route::get('/top', [TopController::class, 'showTopForm']);




