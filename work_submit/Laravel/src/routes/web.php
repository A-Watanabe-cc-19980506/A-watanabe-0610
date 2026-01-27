<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Admin\AdminController;

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Top\ListController;

use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Request;

use App\Http\Controllers\Top\TopController;
use App\Http\Controllers\Top\FavoriteController;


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

    //  管理者画面
    Route::get('/', [AdminController::class, 'index'])->name('index');


    Route::resources([
        'products' => ProductController::class,
    ]);

    Route::resources([
        'notifications' => NotificationController::class,
    ]);

    // ->middleware('admin.auth');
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
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// 戻るボタン用ルート
Route::post('/register/back', [RegisterController::class, 'back'])
    ->name('register.back');

// トップ画面
ROute::get('/', [TopController::class, 'index'])
->name('top');


Route::get('/top/detail/{id}', [TopController::class, 'showDetail'])
->name('showDetail');

// お気に入り
Route::middleware('auth')->group(function () {
    Route::post('/favorites/{product}', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/favorites/{product}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});
// お気に入り追加後、トップに表示
Route::get('/top/favorites', [TopController::class, 'favoriteList'])
    ->middleware('auth')
    ->name('favorites.list');

    // カテゴリの送信先
Route::get('/top/category/{category}', [TopController::class, 'showCategory'])
    ->name('top.category');

Route::get('/notifications/list', [ListController::class, 'index'])
    ->name('notification.list');

Route::get('/notifications/detail/{notification}', [ListController::class, 'show'])
    ->name('notification.detail');


