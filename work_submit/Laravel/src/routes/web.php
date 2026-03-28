<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\admin\NoticeController as AdminNoticeController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\User\FavoriteController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\User\NoticeController as UserNoticeController;
use App\Http\Middleware\AdminMiddleware;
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
Route::group(['prefix' => '/admin', 'as' => 'admin.','middleware' => ['auth', AdminMiddleware::class]], function(){
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');

  Route::resource('products', AdminProductController::class)->except(['show']);

  Route::resource('notices', AdminNoticeController::class)->except(['show']);
});




Route::get('/',[UserController::class,'user']) -> name('top');

Route::get('/login',[LoginController::class,'showLogin']) -> name('showlogin');

Route::post('/login',[LoginController::class,'login']) -> name('login');

Route::get('/logout',[LoginController::class,'logout']) -> name('logout');

Route::get('/register',[RegisterController::class,'showRegister']) -> name('register.form');

Route::post('/register',[RegisterController::class,'back']) -> name('register.back');

Route::post('/confirm',[RegisterController::class,'confirm']) -> name('register.confirm');

Route::post('/complete',[RegisterController::class,'complete']) -> name('register.complete');

Route::get('/user',[UserProductController::class,'index']) -> name('index');

Route::get('/products/{product_id}', [UserProductController::class, 'show'])->name('products.show');

Route::post('/favorites/{product_id}', [FavoriteController::class, 'store'])
  ->name('favorites.store')
  ->middleware('auth');
Route::delete('/favorites/{product_id}', [FavoriteController::class, 'destroy'])->middleware('auth'); 

Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/notices', [UserNoticeController::class, 'index'])->name('notices.index');
Route::get('/notices/{id}', [UserNoticeController::class, 'show'])->name('notices.show');

