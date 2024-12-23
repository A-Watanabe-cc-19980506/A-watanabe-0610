<?php

namespace App\Http\Controllers\admin\product;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\RegistProductRequest;

class ProductController extends Controller
{
    public function addView()
    {
        $categories = Category::all()->toArray();
        return view('admin.product.add', compact('categories'));
    }
    
    public function add(RegistProductRequest $request)
    {
        $dir = 'product';
        $file_name = $request->file('image_path')->getClientOriginalName();
        $request->file('image_path')->storeAs('public/' . $dir, $file_name);

        Product::create
        ([
            'category_id' => $request['category_id'],
            'name' => $request['name'],
            'price' => $request['price'],
            'image_path' => 'storage/' . $dir . '/' . $file_name,
        ]);
        return redirect()->route('admin.product.list');
    }
}
