<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category; 
use Illuminate\Http\Request;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::findOrFail($id);
        
        $is_admin = false;
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === User::ROLE_ADMIN) {
                $is_admin = true;
            }
        }

        return view('product.show', compact('product', 'is_admin'));
    }

    public function category($id)
    {
        $category = Category::findOrFail($id); 
        $products = Product::where('category_id', $id)->get();
        $chunkedProducts = $products->chunk(3);
        
        $is_admin = false;
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === User::ROLE_ADMIN) {
                $is_admin = true;
            }
        }
        
        return view('product.category', compact('chunkedProducts', 'category', 'is_admin'));
    }
}