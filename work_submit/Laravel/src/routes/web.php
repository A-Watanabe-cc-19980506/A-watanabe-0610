<?php

use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;

use App\Http\Middleware\EnsureAdminUser;

use Illuminate\Support\Facades\Auth;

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
Route::middleware(EnsureAdminUser::class)->group(function(){
  // 管理画面トップ
  Route::get('/admin', 'admin\AdminController@index')->name('admin.index');
  // 商品登録画面
  Route::get('/admin/product/add', 'admin\ProductController@add')->name('admin.product.add');
});

//登録画面
Route::view('/auth/register', 'auth.register');

//登録確認画面
Route::post('/auth/confirm', 'AuthController@confirm');

//完了画面
Route::post('/auth/complete', 'AuthController@complete');

//ログイン画面
Route::view('/auth/login', 'auth.login');

//ログイン認証
Route::post('/auth/login', 'AuthController@authLogin');

//トップ画面
Route::view('/top', 'top');

//ログアウト
Route::get('/auth/logout', 'AuthController@logout');

