<?php

namespace App\Http\Controllers;

use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\login\LoginController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;
use App\Http\Controllers\user\UserController;
use Illuminate\Http\Request;
use App\Http\Middleware\CheckAdmin;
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


// ユーザ画面トップ
Route::get('/', [UserController::class, 'index'])->name('/');

//ログイン,会員登録画面
// ログイン画面
Route::get('/login', [LoginController::class, 'loginShow'])->name('loginShow');
Route::post('/login', [LoginController::class, 'login']);
// 会員登録画面
Route::get('/registration', [LoginController::class, 'registration']);
// 確認画面
Route::post('/confirm', [LoginController::class, 'confirm']);
// 完了画面
Route::post('/complete', [LoginController::class, 'complete']);
// ログアウト
Route::get('/logout', [LoginController::class, 'logout']);

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => ['auth','admin']], function () {
    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index']);

    // 商品ページ
    Route::resource('products', ProductController::class);
    // お知らせページ
    Route::resource('notifications', NotificationController::class);

});