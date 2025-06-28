<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NewsController;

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

  Route::get('/', [AdminController::class, 'index'])->name('index');

  // ⚪︎商品管理のルート 
  Route::get('/product', [ProductController::class, 'index'])->name('product');
  Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
  Route::post('/product/add/store', [ProductController::class, 'store'])->name('product.store');
  Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
  Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
  Route::put('/product/{product}/update', [ProductController::class, 'update'])->name('product.update');
  Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('product.destroy');

  // ⚪︎ニュース管理のルート
  Route::get('/news', [NewsController::class, 'index'])->name('news');
  Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
  Route::post('/news/store', [NewsController::class, 'store'])->name('news.store');
  Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');
  Route::get('/news/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
  Route::put('/news/{news}/update', [NewsController::class, 'update'])->name('news.update');
  Route::delete('/news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');

});

Route::get('/', function () {
  return view('shop'); 
})->name('shop');

Route::get('/register', function () {
  return view('form'); 
})->name('register.form');

Route::get('/login/error', function () {
  return view('logout'); 
})->name('logout.page');

Route::get('/login', function () {
  return view('login'); 
})->name('login')->middleware('guest');

Route::post('/register/confirm',[RegisterController::class, 'confirm'])->name('register.confirm');

Route::post('/register/complete',[RegisterController::class, 'processRegistration'])->name('register.process');

Route::post('/login/process',[LoginController::class, 'login'])->name('login.shop');

Route::get('/logout', [LoginController::class, 'logout'])->name('logout.shop');

Route::get('/login/check', [LoginController::class, 'loginCheck'])->name('login.check');