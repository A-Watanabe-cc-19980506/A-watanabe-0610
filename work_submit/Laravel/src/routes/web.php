<?php

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\admin\NoticeController;
use App\Http\Requests\RegistrationRequest;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\TopController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\UserController;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.','middleware'=>['auth','admin']], function(){
  // 管理画面トップ
  Route::get('/index', [AdminController::class,'index'])->name('index');
  // 商品
  Route::get('/product/add', [ProductController::class,'add'])->name('product.add');
  Route::post('/product/store', [ProductController::class,'store'])->name('product.store');
  Route::get('/product/list', [ProductController::class,'list'])->name('product.list');
  Route::get('/product/detail/{id}', [ProductController::class,'detail'])->name('product.detail');
  Route::post('/product/update/{id}', [ProductController::class,'update'])->name('product.update');
  Route::post('/product/destroy/{id}', [ProductController::class,'destroy'])->name('product.destroy');
  //お知らせ
  Route::get('/notice/add', [NoticeController::class,'add'])->name('notice.add');
  Route::post('/notice/store', [NoticeController::class,'store'])->name('notice.store');
  Route::get('/notice/list', [NoticeController::class,'list'])->name('notice.list');
  Route::get('/notice/detail/{id}', [NoticeController::class,'detail'])->name('notice.detail');
  Route::post('/notice/update/{id}', [NoticeController::class,'update'])->name('notice.update');
  Route::post('/notice/destroy/{id}', [NoticeController::class,'destroy'])->name('notice.destroy');
});
//ログイン
Route::get('/login', [loginController::class, 'login'])->name('login');
Route::post('/login', [loginController::class, 'postlogin'])->name('postlogin');
Route::get('/logout-screen',[loginController::class,'screen'])->name('screen');
Route::get('/logout',[loginController::class,'logout'])->name('logout');
//トップ画面
Route::get('/top', [TopController::class, 'top'])->name('top');
Route::post('/top', [TopController::class, 'top'])->name('toppost');
//トップ画面お知らせ
Route::get('/notice',[TopController::class,'notice'])->name('notice');
Route::get('/detail/{id}',[TopController::class,'detail'])->name('notice.detail');
//トップ画面商品一覧
Route::get('/product-list/{id}',[TopController::class,'list'])->name('product.detail');
//トップ画面お気に入り
Route::post('/favorite', [FavoriteController::class, 'add'])->middleware('auth')->name('favorite.add');
//トップ画面カテゴリ別
Route::get('/product-category/{id}',[TopController::class,'category'])->name('category.list');


//会員登録
Route::get('/membership-registration', [RegistrationController::class, 'registration'])->name('registration');
// 確認画面
Route::post('/membership-confirm', [RegistrationController::class, 'confirm'])->name('confirm');
// 完了画面
Route::post('/membership-done', [RegistrationController::class, 'done'])->name('done');

