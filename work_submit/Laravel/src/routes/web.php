<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;


// 管理者用のルート
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
  // 管理者用のトップページ
  Route::get('/', [AdminController::class, 'index'])->name('index');
  // 商品登録画面
  Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
  // 商品一覧画面
  Route::get('/product/all', [ProductController::class, 'all'])->name('product.all');

  // ニュース登録画面
  Route::get('/news/add', [ProductController::class, 'newsAdd'])->name('product.newsAdd');
  // ニュース一覧画面
  Route::get('/news/all', [ProductController::class, 'newsAll'])->name('product.newsAll');
});

Route::get('/register', function () {
  return view('form'); // form.blade.php を表示
})->name('register.form');

//入力した内容を確認画面にPOSTで渡す
Route::post('/register/confirm',[RegisterController::class, 'confirm'])->name('register.confirm');

// 確認画面から入力フォームに戻るためのルート (GETリクエスト)
Route::get('/register/back', [RegisterController::class, 'backToForm'])->name('register.back');

//確認画面から入力した内容をDBに登録する
Route::post('/register/process-complete',[RegisterController::class, 'db_complete'])->name('register.process.complete');

// 確認画面から登録完了画面にPOSTで渡す
Route::get('/register/completed', function () {
  return view('complete'); // complete.blade.php を表示
})->name('register.complete');

// ログイン画面を表示
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');

// ログイン処理
Route::post('/login/complete',[LoginController::class, 'login'])->name('login.shop');

// ログアウト処理
Route::get('logout', [LoginController::class, 'logout'])->name('logout.shop');

Route::get('guestLogin', function() {
  return view('shop');
})->name('guestShop');

Route::get('/home', function() {
  // 認証済みかチェックし、必要ならユーザー情報をビューに渡す
  if (auth()->check()) {
      return view('shop', ['user' => auth()->user()]);
  }
  return redirect()->route('login'); // 未認証ならログインページへ
})->name('shop');


Route::get('/admin', function () {
  // 認証済みかチェック
  if (auth()->check() && auth()->user()->role == '1') {
    return view('admin.index'); // 管理者用トップページを表示
  }elseif (auth()->check() && auth()->user()->role == '0') {
    return redirect()->route('shop'); // 一般ユーザーならショップページへリダイレクト
  }
  return redirect()->route('guestShop'); // 未認証または権限なしならショップページへリダイレクト
})->name('admin.check');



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


