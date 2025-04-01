<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function category($id)
    {
        $categories = Category::find($id);
        $id_view = $id;
        $products = Product::where('category_id', $id_view)->get();

        foreach ($products as $key => $value) {
            $value->price *= 1.10;
        }

        return view('user.category', compact('categories' , 'products'));
    }
   
}
