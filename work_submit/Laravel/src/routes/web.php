<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationsController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. Now create something great!
|
*/

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => 'admin'], function () {
    //管理トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // 商品：Resource Controller
    Route::resource('products', ProductController::class)
        ->parameters(['products' => 'product']);

    // お知らせ：Resource Controller
    Route::resource('notifications', NotificationsController::class)
        ->parameters(['notifications' => 'notification'])
        ->except(['show']); 
});

// 会員登録画面表示
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
// 「戻る」
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');
//会員登録フォームから確認画面へ
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
//確認画面から会員登録完了画面へ
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
//登録完了画面からログイン画面へ
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
//ログイン実行
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
//ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('login.out');

//  /home を「ユーザー用ホーム画面」に
Route::get('/', [HomeController::class, 'index'])->name('user.home');
