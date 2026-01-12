<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Admin\AdminController;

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
Route::group([
  'prefix' => '/admin',
  'as' => 'admin.',
  'middleware' => 'auth',
], function(){
  Route::get('/', 'admin\AdminController@index')->name('index');
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});


// 会員登録画面
// GET で register に来たら、RegisterController の showRegistrationForm() を動かす
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register.form');

Route::post('/register/confirm', [RegisterController::class, 'confirm'])
    ->name('register.confirm');
// POST で register にきたら、RegisterController の register()　を動かす
Route::post('/register', [RegisterController::class, 'register'])
    ->name('register');

// 登録完了画面
Route::get('/register/complete', function () {
    return view('auth.complete');
})->name('register.complete');



// ログインボタンのために->name('login')を書く　urlを書かなくてもログインの処理ができる
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 戻るボタン用ルート
Route::post('/register/back', [RegisterController::class, 'back'])
    ->name('register.back');

Route::get('/top', function () {
    return view('top.top');
})->name('top');


Route::get('/admin', function () {
    return redirect('/top');
});

Route::group([
    'prefix' => '/admin',
    'middleware' => 'admin.auth',
], function () {
    Route::get('/', [AdminController::class, 'index']);
});

