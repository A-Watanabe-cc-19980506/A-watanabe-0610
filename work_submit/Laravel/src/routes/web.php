<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController; 
use App\Http\Controllers\admin\AdminController;
<<<<<<< Updated upstream
use App\Http\Controllers\admin\ProductController;

// ユーザートップ
Route::get('/', [HomeController::class, 'index'])->name('home');

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
  // 商品一覧画面
Route::get('/product/home', 'admin\ProductController@home')->name('product.home');
Route::get('/product/list', 'admin\ProductController@list')->name('product.list');
route::get('/product/{id}', 'admin\ProductController@details')->name('product.details');
// お知らせ登録
Route::get('/notice/add', 'admin\NoticeController@add')->name('notice.add');
route::post('/notice/add', 'admin\NoticeController@store')->name('notice.store');
// お知らせ詳細
Route::get('/notice/details/{id}', 'admin\NoticeController@details')->name('notice.details');
Route::post('/notice/delete/{id}', 'admin\NoticeController@delete')->name('notice.delete');
// お知らせ一覧
Route::get('/notice/list', 'admin\NoticeController@list')->name('notice.list');
=======
use App\Http\Controllers\admin\ProductController as AdminProductController; 
use App\Http\Controllers\admin\NoticeController;

// ホーム画面
Route::get('/', [HomeController::class, 'index'])->name('home');

// 一般
Route::get('/products', [ProductController::class, 'index'])->name('product.index');
Route::get('/products/{id}', [ProductController::class, 'detail'])->name('product.detail');
Route::get('/category/{id}', [ProductController::class, 'category'])->name('product.category');
Route::get('/notifications', [NoticeController::class, 'index'])->name('notice.index'); 
>>>>>>> Stashed changes

// 管理画面
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'is_admin']], function() {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/home', [HomeController::class, 'index'])->name('home.index');

    // 商品管理
    Route::get('/products', [AdminProductController::class, 'index'])->name('product.index');
    Route::get('/products/create', [AdminProductController::class, 'showForm'])->name('product.showForm');
    Route::post('/products', [AdminProductController::class, 'store'])->name('product.store');
    Route::get('/products/{id}', [AdminProductController::class, 'detail'])->name('product.detail');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('product.update');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('product.destroy');
    // お知らせ管理
    Route::get('/notifications/create', [NoticeController::class, 'showForm'])->name('notice.showForm');
    Route::post('/notifications', [NoticeController::class, 'store'])->name('notice.store');
    Route::get('/notifications', [NoticeController::class, 'index'])->name('notice.index');
    Route::get('/notifications/{id}', [NoticeController::class, 'detail'])->name('notice.detail');
    Route::delete('/notifications/{id}', [NoticeController::class, 'destroy'])->name('notice.destroy');
    Route::put('/notifications/{id}', [NoticeController::class, 'update'])->name('notice.update');
});

// 認証関連
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route::get('/dashboard', function () {
//   return view('dashboard');
// })->name('dashboard');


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


