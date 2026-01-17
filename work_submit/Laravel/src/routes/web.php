<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Admin\AdminController;

use App\Http\Controllers\Admin\ProductController;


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
    'middleware' => 'admin.auth',
], function () {

    Route::get('/', [AdminController::class, 'index'])->name('index');
});

// 会員登録画面
// GET で register に来たら、RegisterController の showRegistrationForm() を動かす
Route::get('/register/confirm', [RegisterController::class, 'showConfirm'])
    ->name('register.confirm.form');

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

Route::get('/', function () {
    return view('top.top');
})->name('top');

// 登録画面へ
Route::get('/admin/product/add', [ProductController::class, 'showAddForm'])
    ->name('admin.product.add')
    ->middleware('admin.auth');

// 商品登録画面
Route::post('/admin/product/add', [ProductController::class, 'add'])
    ->name('admin.product.index')
    ->middleware('admin.auth');

    // 登録後画面の表示
Route::get('/admin/product/index', [ProductController::class, 'showIndex'])
    ->name('index');

    

    

    

    // POST できたら、ProductController の なんか()　を動かす
// Route::post('/register', [ProductController::class, 'register'])
//     ->name('register');