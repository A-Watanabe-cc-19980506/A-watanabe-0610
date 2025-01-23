<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\RegistUpdateRequest;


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

    public function listView()
    {
        $products = Product::all()->toArray();
        return view('admin.product.list', compact('products'));
    }

    public function listDelete($id)
    {
        Product::find($id)->delete();
        return redirect()->route('admin.product.list');
    }

    public function detailView($id)
    {
        $products = Product::find($id)->toArray();
        return view('admin.product.detail', compact('products'));
    }

    public function update(RegistUpdateRequest $request, $id)
    {
        $product = Product::find($id);
        $product->update($request->all());
        return redirect()->route('admin.product.list');
    }
}
