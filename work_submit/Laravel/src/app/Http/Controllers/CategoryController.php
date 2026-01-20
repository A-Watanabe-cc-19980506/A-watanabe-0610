<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('user.categories_products', compact('categories'));
    }

    public function products(Category $category)
    {
        $products = $category->products()->paginate(12);
        return view('user.categories_products', compact('category', 'products'));
    }
}

