<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TopController;



// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

//ユーザートップ画面
Route::get('/toppage', 
[TopController::class, 'toppage'])->name ('toppage');
   //管理者
   Route::get('/admin_top', 
   [AuthController::class, 'admin_top'])->name ('admin_top');
   //その他
   Route::get('/members_top', 
   [AuthController::class, 'members_top'])->name ('members_top');

//ログインページ
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');

//ログイン処理
Route::post('/login',  [AuthController::class, 'login'])->name('login');


// ログアウト機能
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// 会員登録
//入力画面
Route::get('/registration', [RegistrationController::class, 'showRegister'])->name ('registration');
Route::post('/registration',
[RegistrationController::class, 'showRegister']);
//確認画面
Route::post('/confirm', [RegistrationController::class, 'confirm'])->name ('confirm');
//完了画面
Route::post('/complete', [RegistrationController::class, 'complete'])->name ('complete');


