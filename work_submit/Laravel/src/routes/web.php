<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;

// ユーザートップ
Route::get('/', [HomeController::class, 'index'])->name('home');

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
  // 商品一覧画面
Route::get('/product/home', 'admin\ProductController@home')->name('product.home');
Route::get('/product/list', 'admin\ProductController@list')->name('product.list');
route::get('/product/{id}', 'admin\ProductController@details')->name('product.details');
// お知らせ登録
Route::get('/notice/add', 'admin\NoticeController@add')->name('notice.add');
route::post('/notice/add', 'admin\NoticeController@store')->name('notice.store');
// お知らせ詳細
Route::get('/notice/details/{id}', 'admin\NoticeController@details')->name('notice.details');
Route::post('/notice/delete/{id}', 'admin\NoticeController@delete')->name('notice.delete');
// お知らせ一覧
Route::get('/notice/list', 'admin\NoticeController@list')->name('notice.list');

});

// 会員登録
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
// ログイン
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
// ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route::get('/dashboard', function () {
//   return view('dashboard');
// })->name('dashboard');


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


