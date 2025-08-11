<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class CategoryController extends Controller
{
  public function show($id)
    {
        $category = Category::findOrFail($id);
        // そのカテゴリの商品だけ取得
        $products = Product::where('category_id', $id)->get();

        return view('product.category', compact('category', 'products'));
    }
}
