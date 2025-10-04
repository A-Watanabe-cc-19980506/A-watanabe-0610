<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AdminController;


Route::get('/No_Name', [TopController::class, 'index'])->name('top');
Route::get('/No_Name/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/No_Name/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/No_Name/register/new', [RegisterController::class, 'showRegistrationForm'])->name('register.new');
Route::post('/No_Name/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/No_Name/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

Route::get('/No_Name/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/No_Name/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::prefix('No_Name/admin')->middleware(['admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.top');

    
    Route::get('/product', [AdminController::class, 'productIndex'])->name('admin.product.index');
    Route::get('/product/add', [AdminController::class, 'productAdd'])->name('admin.product.add');

    Route::get('/notification', [AdminController::class, 'notificationIndex'])->name('admin.notification.index');
    Route::get('/notification/add', [AdminController::class, 'notificationAdd'])->name('admin.notification.add');
});