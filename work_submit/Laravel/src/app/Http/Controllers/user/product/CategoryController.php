<?php

namespace App\Http\Controllers\user\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class CategoryController extends Controller
{
    public function categoryView($id)
    {
        $categories = Category::where('id', $id)->first('category')->toArray();
        $products = Product::where('category_id', $id)->get()->toArray();

        return view('user.product.category', compact('products','categories'));
    }
}
