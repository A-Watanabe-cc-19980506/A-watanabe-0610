<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    // カテゴリ別の商品一覧
    public function show($id)
    {
        // カテゴリを取得
        $category = Category::findOrFail($id);

        // カテゴリに紐づく商品一覧を取得
        $products = $category->product; // Category.phpで hasMany Product が必要

        return view('user.category.category', compact('category', 'products'));
    }
}