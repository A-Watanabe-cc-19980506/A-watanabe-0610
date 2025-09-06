<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\User; 

class FavoriteController extends Controller
{

    public function store(int $id)
    {
        $user = Auth::user();
        
        if (!$user->favorites()->where('product_id', $id)->exists()) {
            $user->favorites()->attach($id);
        }
        
        return response()->json(['is_favorited' => true]);
    }
    public function destroy(int $id)
    {
        $user = Auth::user();

        // お気に入りから商品を削除
        $user->favorites()->detach($id);
        
        return response()->json(['is_favorited' => false]);
    }
}