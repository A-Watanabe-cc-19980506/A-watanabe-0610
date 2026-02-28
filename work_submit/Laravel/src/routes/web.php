<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\TopController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Auth;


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
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin']], function () {
    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');
    // 商品登録画面
    Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
});

// ログイン画面表示
Route::get('/login', [LoginController::class, 'index'])->name('login.form');

// ログイン処理
Route::post('/login', [LoginController::class, 'login'])->name('login');

// ログアウト処理
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 会員登録画面表示
Route::get('/register', [RegisterController::class, 'index'])->name('register');

// 会員登録確認
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');

// 会員登録完了
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('complete');

// 会員トップ
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.index');
        }
        return redirect()->route('user.top');
    }
    return view('guest.top');
})->name('guest.top');

Route::get('/user/top', [TopController::class, 'index'])
    ->middleware('auth')
    ->name('user.top');