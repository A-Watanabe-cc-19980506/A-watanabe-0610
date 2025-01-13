<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;


class TopController extends Controller
{
    public function topView()
    {
        $products = Product::all()->toArray();
        $categories = Category::all()->toArray();

        return view('user.top', compact('products','categories'));
    }
}
