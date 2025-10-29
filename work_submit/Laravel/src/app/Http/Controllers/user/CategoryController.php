<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    // カテゴリ画面表示
    public function show(Category $category)
    {
        $products = $category->products;
        return view('user.category.show', [
            'category' => $category,
            'products' => $products,
        ]);
    }
}
