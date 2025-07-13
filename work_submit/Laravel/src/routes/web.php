<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\admin\ProductController as AdminProductController; 
use App\Http\Controllers\admin\NotificationController as AdminNotificationController;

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

// お気に入り登録
Route::post('/favorites', [FavoriteController::class, 'store'])->name('favorites.store');

// お気に入り解除
Route::delete('/favorites/{product_id}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

// お気に入り一覧（マイページ or TOP用）
Route::get('/favorites', [ProductController::class, 'favoriteList'])->name('favorites.index');

 Route::post('/products/{product}/favorite', [FavoriteController::class, 'toggle'])
    ->middleware('auth')
    ->name('favorites.toggle');
// ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 一般
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/category/{id}', [ProductController::class, 'category'])->name('products.category');
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('notifications.show'); 

// 管理画面
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin.redirect']], function() {
    Route::get('/', [AdminController::class, 'index'])->name('index');  // 管理画面TOP
    Route::resources([
        'products' => AdminProductController::class,    // 商品管理
        'notifications' => AdminNotificationController::class,  // お知らせ管理
    ]);
   
});
?>