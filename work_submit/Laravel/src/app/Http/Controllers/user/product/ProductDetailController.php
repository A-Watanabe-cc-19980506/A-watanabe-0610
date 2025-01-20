<?php

namespace App\Http\Controllers\user\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class ProductDetailController extends Controller
{
    public function detailView($id)
    {
        $products = Product::find($id);
        $user_id = Auth::check() ? Auth::user()->id : null;

        $favorite = Favorite::where('user_id', $user_id)->where('product_id', $id)->first();

        return view('user.product.detail', compact('products', 'favorite'));
    }
}
