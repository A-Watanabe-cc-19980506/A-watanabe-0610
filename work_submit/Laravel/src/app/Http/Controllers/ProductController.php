<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category; 
use Illuminate\Http\Request;
use App\Models\Favorite;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('product.show', compact('product'));
    }

    public function category($id)
    {
        $category = Category::findOrFail($id); 
    $products = Product::where('category_id', $id)->get();
    $chunkedProducts = $products->chunk(3);
    return view('product.category', compact('chunkedProducts', 'category'));
    }
}

