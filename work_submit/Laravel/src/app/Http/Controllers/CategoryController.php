<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;


class CategoryController extends Controller
{
    public function show($id)
    {
        // カテゴリーを取得し、そのカテゴリーに属する商品一覧を取得
        $categories = Category::with('products')->findOrFail($id);
        $products = $categories->products;

        return view('category_top', compact('categories', 'products'));
    }
}
