<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
public function category($categoryId)
    {
        $isCategory =true;
        $products =Product::where('category_id', $categoryId)->get();
        $category =Category::findOrFail($categoryId);
        return view('user.product.category', compact('category', 'products', 'isCategory'));
    }
}