<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController; 
use App\Http\Controllers\Auth\LoginController;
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
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

// 一般ユーザー向けのトップページ
Route::get('/', function () {
    return redirect()->route('user.home');
});

///registerのルートをGETとPOST両方受けるようにする
Route::match(['get', 'post'], '/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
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
// 管理者トップ
Route::get('/admin/home', function () {
    return view('admin.index');
})->name('admin.index');

//  /home を「ユーザー用ホーム画面」に
Route::get('/home', function () {
    return view('user.home');
})->name('user.home');