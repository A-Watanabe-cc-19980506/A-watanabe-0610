<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NotificationController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;


Route::get('/', [TopController::class, 'index'])->name('top');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.list');
Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('notifications.detail');

Route::get('/products/detail/{id}', [ProductController::class, 'detail'])->name('product.detail');

Route::get('/categories/{category_id}', [CategoryController::class, 'show'])->name('product.category');

Route::post('/products/favorites/{product_id}', [FavoriteController::class, 'store'])->name('favorite.store');
Route::delete('/products/favorites/{product_id}', [FavoriteController::class, 'destroy'])->name('favorite.destroy');

Route::get('/favorites', [FavoriteController::class, 'index'])
     ->name('favorites.list')
     ->middleware('auth');

Route::prefix('admin')->middleware(['admin'])->name('admin.')->group(function () {

    Route::get('/', [AdminController::class, 'index'])->name('index');

    Route::resource('products', AdminProductController::class)->except(['show']);

    Route::resource('notifications', AdminNotificationController::class)->except(['show']);
});