<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class UserProductController extends Controller
{
public function details($id)
    {
        $products = Product::findOrFail($id);

        $isFavorited = false;
        if (auth()->check()) {
            $isFavorited = Favorite::where('user_id', auth()->id())
                                   ->where('product_id', $products->id)
                                   ->exists();
        }

        return view('user.product.details', compact('products', 'isFavorited'));
    }

}

