<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // カテゴリ別商品一覧
    public function show($id)
    {
        $category = Category::with('product')->findOrFail($id);
        $categories = Category::all();
        return view('category.show', compact('category', 'categories'));
    }
}
