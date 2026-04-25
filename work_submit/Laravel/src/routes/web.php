<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/', [HomeController::class, 'index']);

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

// ログイン
Route::get('/login', [LoginController::class, 'showLoginForm']);
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);

// 会員登録
Route::get('/register', [RegisterController::class, 'showRegistrationForm']);
Route::post('/register/confirm', [RegisterController::class, 'confirm']);
Route::post('/register/store', [RegisterController::class, 'store']);
Route::get('/register/complete', [RegisterController::class, 'complete']);

// トップ
Route::get('/home', [HomeController::class, 'index']);

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){

// 管理画面トップ
Route::get('/', 'admin\AdminController@index')->name('index');

// 商品登録画面
Route::get('/product/add', 'admin\ProductController@add')->name('product.add');

//ログアウト処理
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
});

});
