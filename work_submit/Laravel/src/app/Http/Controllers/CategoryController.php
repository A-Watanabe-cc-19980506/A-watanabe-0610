<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    
    public function show($category_id)
    {
        $category = Category::with('products')->findOrFail($category_id);

        return view('categories.show', compact('category'));
    }
}