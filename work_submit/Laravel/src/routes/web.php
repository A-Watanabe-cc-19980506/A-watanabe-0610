<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\NotificationController; 
use App\Http\Controllers\ShopController;
use App\Http\Controllers\FavoriteController;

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
Route::prefix('admin')->name('admin.')->middleware('admin.check')->group(function (){
  Route::get('/', [AdminController::class, 'index'])->name('index');

  // ⚪︎商品管理のルート 
  Route::resource('products', ProductController::class);

  // ⚪︎ニュース管理のルート
  Route::resource('notifications', AdminNotificationController::class);

});

Route::get('/',[ShopController::class,'index'])->name('shop');
Route::get('/product/detail/{product}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/category/{category}',[ShopController::class,'category_list'])->name('category.list');
Route::get('/notification',[NotificationController::class,'index'])->name('notification.list');
Route::get('/notification/{notification}',[NotificationController::class,'show'])->name('notification.detail');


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

Route::post('/products/{product}/favorite', [FavoriteController::class, 'toggle'])->name('products.favorite.toggle')->middleware('auth');