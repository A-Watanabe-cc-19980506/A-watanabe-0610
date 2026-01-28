<?php

namespace App\Http\Controllers\Top;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\TopRequest;
use App\Models\Product;
use App\Models\Category;

class TopController extends Controller
{
    public function index()
    {
        $products = Product::all();
        // $taxPrice = $product->taxed_price;
        $favoriteProducts = collect();

        if (auth()->check()) {
            $favoriteProducts = auth()->user()->favorites()->get();
        }

        $categories = Category::all();

        return view('top.top', compact('products', 'favoriteProducts', 'categories',
        //  'taxPrice'
        ));
    }


    public function showDetail($id)
    {
        $product = Product::findOrFail($id);

        $taxPrice = $product->taxed_price;

        $isFavorited = false;
        if (auth()->check()) {
            $isFavorited = auth()->user()
                ->favorites()
                ->where('product_id', $product->id)
                ->exists();
        } 

        return view('top.detail', compact('product', 'isFavorited' ,'taxPrice'));
    }

    public function showCategory(Category $category)
    {
        $products = Product::where('category_id', $category->id)->get();

        return view('top.category', compact('category', 'products'));
    }

    public function showNotificationList()
    {
        return view('notification.list');
    }
}
