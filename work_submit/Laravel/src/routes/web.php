<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterFormController;
use App\Http\Controllers\LoginAuthController;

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


//登録フォーム
Route::group(['middleware' => ['guest']], function () {
  Route::group(['prefix' => '/register', 'as' => 'register.'], function () {
    //登録画面トップ
    Route::get('/input', function () {return view('/register/input');})->name('input');
    //送信処理
    Route::post('/input', [RegisterFormController::class, 'confirm'])->name('confirm');
    //確認画面
    Route::get('/confirm', function () {return view('/register/confirm');})->name('showConfirm');
    //登録処理
    Route::post('/confirm', [RegisterFormController::class, 'complete'])->name('complete');
    //完了画面
    Route::get('/complete', function () {return view('/register/complete');})->name('showComplete');
  });
});

//ログイン
Route::group(['middleware' => ['guest']], function () {
  // ログイン画面
  Route::get('login', function () {return view('login');})->name('login');
  // ログイン処理
  Route::post('login', [LoginAuthController::class, 'login'])->name('loginExec');
});
// ログアウト
Route::group(['middleware' => ['auth']],function () {
  // ログアウト画面
  Route::get('logout', function () {return view('logout');})->name('logout');
  // ログアウト処理
  Route::post('logout', [LoginAuthController::class, 'logout'])->name('logoutExec');
});


//ユーザー画面
Route::group(['prefix' => '/user', 'as' => 'user.'], function () {
  // ユーザー画面トップ
  Route::get('/', function () {return view('user/top');})->name('top');
  //ログイン済みユーザー画面トップ
  Route::group(['middleware' => ['auth', 'can:user']], function () {
    Route::group(['prefix' => '/login', 'as' => 'login'], function () {
      Route::get('/', function () {return view('user/login/loginTop');})->name('Top');
    });
  });
});

// 管理画面
Route::group(['middleware' => ['auth','can:admin']], function (){
  Route::group(['prefix' => '/admin', 'as' => 'admin.'], function () {
    // 管理画面トップ
    Route::get('/index', 'admin\AdminController@index')->name('index');
    // 商品登録画面
    Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
  });
});