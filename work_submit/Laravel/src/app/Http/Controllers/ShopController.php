<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Category;


class ShopController extends Controller
{
    public function index() {
        $products = Product::all();
        $favorites = Favorite::all();
        $categories = Category::all();
        return view('shop.index', compact('products','favorites','categories'));
    }

    public function show(Product $product){
        return view('shop.show', compact('product'));
    }

    public function categoryList(Category $category){

        $products = $category->products()->get();

        return view('shop.category.list', compact('products', 'category'));
    }
}