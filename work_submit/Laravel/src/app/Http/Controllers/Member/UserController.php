<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //一覧
    public function index()
    {
        $products = Product::with('category')
        ->latest()
        ->get();

        return view('top', compact('products'));
    }    
    
    //商品詳細ページ
     public function detail($id)
    {
        $product = Product::with('category')
                    ->findOrFail($id);

        return view('product_detail', compact('product'));
    }

    //カテゴリ別商品一覧
    public function category($id)
    {
        $category = Category::findOrFail($id);

        $products = Product::where('category_id', $id)
                    ->latest()
                    ->get();

        return view('top', compact(
            'products',
            'category'
        ));
    }
}
