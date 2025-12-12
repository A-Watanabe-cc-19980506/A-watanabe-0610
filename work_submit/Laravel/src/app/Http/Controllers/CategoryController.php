<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('category_list', compact('categories'));
    }

    public function category($categoryId)
    {
        $isCategory = true;
        $products = Product::where('category_id', $categoryId)->get();
        $category = Category::findOrFail($categoryId);

        return view('category', compact('category', 'products', 'isCategory'));
    }
}
