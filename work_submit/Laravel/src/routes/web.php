<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\User\NotificationController as UserNotificationController;
use App\Http\Controllers\User\FavoriteController as UserFavoriteController;

Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::resource('products', AdminProductController::class);
        Route::resource('notifications', AdminNotificationController::class);
    });

Route::get('/', [UserController::class, 'dashboard'])->name('user.dashboard');
Route::get('/notifications', [UserNotificationController::class, 'index'])->name('notifications.index');
Route::get('/notifications/{id}', [UserNotificationController::class, 'show'])->name('notifications.show');
Route::get('/products/{product}', [UserProductController::class, 'show'])->name('products.show');
Route::get('/categories/{category}/products', [UserProductController::class, 'category'])->name('categories.products');

Route::get('/ajax/products', [UserController::class, 'ajaxProducts'])->name('ajax.products');
Route::get('/ajax/categories', [UserController::class, 'ajaxCategories'])->name('ajax.categories');
Route::middleware('auth')->get('/ajax/favorites', [UserController::class, 'ajaxFavorites'])->name('ajax.favorites');

Route::middleware('auth')->group(function () {
    Route::post('/favorites/{product}', [UserFavoriteController::class, 'toggle'])
        ->name('favorites.toggle');
});

Route::get('/register', [RegisterController::class, 'showForm'])->name('register.form');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');