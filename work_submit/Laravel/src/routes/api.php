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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
//お気に入り登録
Route::post('/api/favorite/store', 'FavoriteController@store')->name('store');
  
//お気に入り削除
Route::delete('/api/favorite/destroy', 'FavoriteController@destroy')->name('destroy');