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
  Route::get('/', [AdminController::class, 'index'])->name('index');

  Route::get('/product/add', function () {
    return view('admin.product.add');
  })->name('product.add');

  Route::post('/product/add/process', [ProductController::class, 'create'])->name('product.create');


  Route::get('/product/all', [ProductController::class, 'index'])->name('product.all');

  Route::get('/news/add', [ProductController::class, 'newsAdd'])->name('product.newsAdd');
  Route::get('/news/all', [ProductController::class, 'newsAll'])->name('product.newsAll');

});

Route::get('/', function () {
  return view('shop'); 
})->name('shop');

Route::get('/register', function () {
    return view('form'); 
})->name('register.form');

Route::get('/register/complete', function () {
  return view('complete'); 
})->name('register.complete');

Route::get('/login/error', function () {
  return view('logout'); 
})->name('logout.page');

Route::get('/login', function () {
  if (auth()->check()) {
      return redirect()->route('logout.page');
    }
  return view('login'); 
})->name('login')->middleware('guest');

Route::post('/register/confirm',[RegisterController::class, 'confirm'])->name('register.confirm');

Route::post('/register/process',[RegisterController::class, 'processRegistration'])->name('register.process');

Route::post('/login/process',[LoginController::class, 'login'])->name('login.shop');

Route::get('/logout', [LoginController::class, 'logout'])->name('logout.shop');

Route::get('/login/check', [LoginController::class, 'loginCheck'])->name('login.check');