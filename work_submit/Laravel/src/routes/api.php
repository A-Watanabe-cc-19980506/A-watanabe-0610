<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->group(function (Request $request) {
    //お気に入り登録
    Route::post('/favorite/{product}', 'FavoriteController@store')->name('api.favorite.store ');
    //お気に入り削除
    Route::delete('/favorite/{product}', 'FavoriteController@destroy')->name('api.favorite.destroy');
    return $request->user();
});

Route::prefix('api') //prefixを削除
         ->middleware('auth:sanctum')->group(function (Request $request) {
            //お気に入り登録
            Route::post('/favorite/{product}', 'FavoriteController@store')->name('api.favorite.store ');
            //お気に入り削除
            Route::delete('/favorite/{product}', 'FavoriteController@destroy')->name('api.favorite.destroy');
            return $request->user();
        });