<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();  //cayrgory一覧取り出す
        return view('categories.index',compact('categories'));  //ビュー表示  //$categories変数を渡す
    }

    public function show(Category $category)
    {
        $products = Product::where('category_id',$category->id)->get();
        return view('categories.show',compact('category','products'));
    }
}