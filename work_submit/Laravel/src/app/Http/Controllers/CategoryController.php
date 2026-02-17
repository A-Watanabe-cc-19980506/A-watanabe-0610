<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;


class CategoryController extends Controller
{
    public function show($category_id = null)
    {
        // クエリビルダを使ってベースのクエリを作成
        $query = Product::query();

        // 検索条件（カテゴリID）が存在する場合、whereで絞り込み
        if ($category_id) {
            $query->where('category_id', $category_id);
        }

        // 登録商品を取得する
        $products = Product::latest()->get();
        // カテゴリを取得する
        $categories = Category::latest()->get();

        return view('category_top', compact('categories', 'products'));
    }
}
