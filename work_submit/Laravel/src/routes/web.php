<?php

use App\Http\Controllers\UsersController;
use App\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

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
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});

Route::get('/login', [UsersController::class, 'showLoginForm'])
->middleware('guest')
->name('login');

Route::get('/regist', function(){
  return view('admin/regist');
});

Route::post('/confirm', 'PostController@post');
Route::post('/complete', 'PostController@create');

Route::post('/login', [UsersController::class, 'login']);
Route::get('/logout', [UsersController::class, 'logout']);


Route::get('/user', function(){
  return view('admin/user');
});

Route::get('/', function(){
  return view('admin/no_user');
})->name('top');

Route::get('/user_logout', function(){
  return view('admin/user_logout');
})->name('user_logout');
?>
