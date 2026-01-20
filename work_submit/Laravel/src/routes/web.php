<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProductController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserNotificationController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::get('/register/back', function () {
    return redirect()->route('register');
})->name('register.back');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

Route::get('/', [UserController::class, 'index'])->name('user.dashboard');

Route::get('/products/{product}', [UserProductController::class, 'show'])->name('products.show');

Route::post('/favorites/{product}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

Route::get('/favorites', [FavoriteController::class, 'index'])
    ->name('favorites.index')
    ->middleware('auth');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

Route::get('/categories/{category}/products', [CategoryController::class, 'products'])
    ->name('categories.products');

Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [UserNotificationController::class, 'index'])
        ->name('notifications.index');

    Route::get('/notifications/{notification}', [UserNotificationController::class, 'show'])
        ->name('notifications.show');
});

Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::resource('products', AdminProductController::class);
        Route::resource('notifications', AdminNotificationController::class);
    });

