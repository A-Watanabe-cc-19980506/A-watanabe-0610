<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\AdministratorController;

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


//トップページ
Route::get('/',[MainController::class,'main'])->name('main');


Route::get('/debug-auth', function () {
    return response()->json([
        'url' => request()->fullUrl(),
        'host' => request()->getHost(),
        'session_id' => session()->getId(),
        'auth_check' => Auth::check(),
        'auth_id' => Auth::id(),
        'cookie_names' => array_keys(request()->cookies->all()),
        'session_cookie_value' => request()->cookie(config('session.cookie')),
        'session_cookie_name' => config('session.cookie'),
    ]);
});

//ログイン画面
Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login'])->name('login_post');
//ログアウト
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
  //管理者ユーザーログイン
  Route::prefix('admin')->name('admin.')->group(function(){
    Route::get('/',[AdminController::class,'index'])->name('index');
    Route::get('/product/add',[ProductController::class,'add'])->name('product.add');
    Route::get('/administrator',[AdministratorController::class,'user'])->name('user');
  });
  //一般ユーザーログイン
  Route::prefix('user')->name('user.')->group(function(){
    Route::get('/',[UserController::class,'index'])->name('index');
  });
});


//会員登録画面
Route::get('/register',[RegisterController::class,'showRegister'])->name('register');
//確認画面
Route::post('/confirm',[RegisterController::class,'confirm'])->name('confirm');
//DB登録用
Route::post('/completed',[RegisterController::class,'store'])->name('completed_store');
//完了画面
Route::get('/completed',[RegisterController::class,'complete'])->name('completed');
