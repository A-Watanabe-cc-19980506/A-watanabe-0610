<?php

namespace App\Http\Controllers\user\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class CategoryController extends Controller
{
    public function category($id)
    {
        $categories = Category::find($id)->toArray();
        return view('user.product.detail', compact('products'));
    }
}
