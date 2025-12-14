<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('user.category.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $products = $category->products;
        return view('user.category.show', compact('category', 'products'));
    }
}
