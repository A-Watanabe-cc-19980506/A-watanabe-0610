<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\NoticeController as UserNoticeController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ProductController as AdminProductController; 
use App\Http\Controllers\admin\NoticeController as AdminNoticeController;

// ホーム画面
Route::get('/', [HomeController::class, 'index'])->name('home');

// ログイン
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// 会員登録
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::post('/register/back', [RegisterController::class, 'back'])->name('register.back');
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

// ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 一般
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'detail'])->name('products.detail');
Route::get('/category/{id}', [ProductController::class, 'category'])->name('products.category');
Route::get('/notifications', [NoticeController::class, 'index'])->name('notice.index');
Route::get('/notifications/{id}', [UserNoticeController::class, 'detail'])->name('notice.detail'); 

// 管理画面
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin.redirect']], function() {
Route::get('/', [AdminController::class, 'index'])->name('index');
Route::get('/home', [HomeController::class, 'index'])->name('home.index');

// 商品管理
Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
Route::get('/products/{id}', [AdminProductController::class, 'show'])->name('products.detail');
Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');

// お知らせ管理
Route::get('/notifications/create', [AdminNoticeController::class, 'create'])->name('notice.create');
Route::post('/notifications', [AdminNoticeController::class, 'store'])->name('notice.store');
Route::get('/notifications', [AdminNoticeController::class, 'index'])->name('notice.index');
Route::get('/notifications/{id}', [AdminNoticeController::class, 'detail'])->name('notice.detail');
Route::delete('/notifications/{id}', [AdminNoticeController::class, 'destroy'])->name('notice.destroy');
Route::put('/notifications/{id}', [AdminNoticeController::class, 'update'])->name('notice.update');

});
?>