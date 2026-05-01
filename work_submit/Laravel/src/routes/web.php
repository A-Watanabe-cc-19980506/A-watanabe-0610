<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Admin\ProductController;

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
Route::prefix('admin')
    ->as('admin.')
    ->middleware(['auth', 'admin'])
    
    ->group(function(){

// 管理画面トップ
Route::get('/', [AuthController::class,'index'])->name('index');
  // 商品登録画面
Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
});


/** ログイン画面 */
Route::get('/login', [AuthController::class, 'login'])->name('login');

/** ログイン処理 */
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

Route::get('/', [AuthController::class, 'top'])->name('user.top');

/** ログアウト */
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/** 会員登録 */
Route::get('/register', [RegisterController::class, 'register'])->name('form.register');
Route::post('/register/confirm',[RegisterController::class,'confirm'])->name('form.confirm');
Route::post('/register/complete',[RegisterController::class,'complete'])->name('form.complete');