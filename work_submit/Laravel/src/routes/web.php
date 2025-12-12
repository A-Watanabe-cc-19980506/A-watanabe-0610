<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\NotificationController;
use App\Http\Controllers\User\FavoriteController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\User\NotificationController as UserNotificationController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within the "web" middleware group.
|
*/

// 管理画面
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'isAdmin'], function () {
    // 管理画面トップ
    Route::get('/', [AdminController::class, 'index'])->name('index');

    Route::resource('products', ProductController::class);
    Route::resource('notifications', NotificationController::class);
});

Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/login', [AuthController::class, 'show'])->name('login.show');

Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

Route::get('/', [UserController::class, 'index'])->name('top');

Route::get('/products/{product}', [\App\Http\Controllers\User\ProductController::class, 'show'])
    ->name('products.show');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/api/favorites', [FavoriteController::class, 'apiIndex'])
        ->name('favorites.api');

    Route::post('/products/{product}/favorite', [FavoriteController::class, 'toggle'])
        ->name('favorites.toggle');
});

Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('/{category}', [CategoryController::class, 'show'])->name('show');
});

Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [UserNotificationController::class, 'index'])->name('index'); 
    Route::get('/{notification}', [UserNotificationController::class, 'show'])->name('show'); 
});