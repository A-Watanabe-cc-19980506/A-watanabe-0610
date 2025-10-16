<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => 'admin'], function(){
  // 管理画面トップ
  Route::get('/', [AdminController::class, 'index'])->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');

  // 商品
  Route::resource('products', ProductController::class);

  // お知らせ
  Route::resource('notifications', NotificationController::class);
});
<<<<<<< HEAD

=======
>>>>>>> cbdd241cdd2ec6d45e6916978292d9c780da8162
// ユーザー画面
Route::get('/', [UserController::class, 'user'])->name('user.display');

// 登録画面
Route::get('/register', [RegisterController::class, 'register'])->name('register.display');

// 「戻る」で登録画面へ
Route::post('/register', [RegisterController::class, 'register_back'])->name('register.back');

// 確認画面
Route::post('/register/confirm', [RegisterController::class, 'confirmation'])->name('register.confirmation');

// 登録完了画面
Route::post('/register/complete', [RegisterController::class, 'completion'])->name('register.completion');

// ログイン画面表示
Route::get('/login', [LoginController::class, 'login_display'])->name('login.display');

// ログイン
Route::post('/login', [LoginController::class, 'login'])->name('login');

// ログアウト画面表示
Route::get('/logout', function () {
  return view('logout_display');
})->name('logout.display');

// ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// トップ⇒ユーザー画面
Route::get('/', [UserController::class, 'home'])->name('home');