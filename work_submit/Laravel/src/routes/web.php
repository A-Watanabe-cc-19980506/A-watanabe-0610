<?php

use App\Http\Controllers\UsersController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\AdminController;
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
Route::group(['prefix' => '/admin', 'as' => 'admin.', 'middleware' => 'admin'], function () {
    // 管理画面トップ
    Route::get('/', 'admin\AdminController@index')->name('index');
    // 商品登録画面
    Route::get('/product/add', 'admin\ProductController@add')->name('product.add');

    Route::post('/product/list_p', 'admin\ProductController@addValidation')->name('product.list_p');
    Route::get('/product/list_p', 'admin\ProductController@redirect')->name('product.list_p.redirect');

    Route::delete('/product/softdelete', 'admin\ProductController@softdelete')->name('product.softdelete');

    Route::get('product/detail/{id}', 'admin\ProductController@detail')->name('product.detail');

    Route::post('/update/{id}', 'admin\ProductController@update')->name('product.update');

    Route::get('/news/add_n', 'admin\NewsController@add')->name('news.add');

    Route::post('/news/list_n', 'admin\NewsController@addValidation')->name('news.list_n');
    Route::get('/news/list_n', 'admin\NewsController@redirect')->name('news.list_n.redirect');

    Route::delete('/news/softdelete', 'admin\NewsController@softdelete')->name('news.softdelete');

    Route::get('news/detail/{id}', 'admin\NewsController@detail')->name('news.detail');

    Route::post('/update_n/{id}', 'admin\NewsController@update')->name('news.update');

    Route::get('/admin_user', 'UsersController@adminUser')->name('admin_user');
});

Route::get('/login', [UsersController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('login');

Route::get('/regist', function () {
    return view('admin/regist');
})->name('regist');

Route::post('/confirm', [PostController::class, 'post']);
Route::post('/complete', [PostController::class, 'create']);

Route::post('/login', [UsersController::class, 'login']);
Route::post('/logout', [UsersController::class, 'logout'])->name('logout');


Route::get('/user', 'UsersController@user')->name('user');

Route::get('/', 'UsersController@top')->name('top');

Route::get('/user_logout', function () {
    return view('admin/user_logout');
})->name('user_logout');

Route::get('/product_detail/{id}', 'UsersController@productDetail')->name('product_detail');

Route::get('/news', 'UsersController@news')->name('news');
Route::get('/content/{id}', 'UsersController@newsContent')->name('content');

Route::post('favorite', 'admin\ProductController@favorite')->name('favorite');

Route::get('/category/{category_id}', 'admin\ProductController@category')->name('category');

?>