<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function category($id)
    {
        $category = Category::findOrFail($id);
        $products = $category->product;
        return view('user.category.category', compact('category', 'products'));
    }
}