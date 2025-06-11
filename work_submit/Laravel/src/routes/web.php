<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;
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

// 管理者用のルート
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
  Route::get('/', [AdminController::class, 'index'])->name('admin.index');

  Route::get('/product/add', [ProductController::class, 'create'])->name('product.add');
  Route::get('/product/all', [ProductController::class, 'index'])->name('product.all');

  Route::get('/news/add', [ProductController::class, 'newsAdd'])->name('product.newsAdd');
  Route::get('/news/all', [ProductController::class, 'newsAll'])->name('product.newsAll');

});



Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register.form');

Route::post('/register/confirm',[RegisterController::class, 'confirm'])->name('register.confirm');

Route::post('/register/process',[RegisterController::class, 'db_complete'])->name('register.process');

Route::get('/register/complete',[RegisterController::class, 'showRegisterComplete'])->name('register.complete');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

Route::post('/login',[LoginController::class, 'login'])->name('login.shop');

Route::get('/logout', [LoginController::class, 'logout'])->name('logout.shop');

Route::get('/', [LoginController::class, 'showHomePage'])->name('shop');

Route::get('/login/check', [LoginController::class, 'loginCheck'])->name('login.check');