<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // 商品一覧
    public function index()
    {
        $products = Product::all();
        return view('admin.product.index', compact('products'));
    }

    // 商品登録画面
    public function create()
    {
        $categories = Category::all();
        return view('admin.product.create', compact('categories'));
    }

    // 商品登録処理
    public function store(StoreProductRequest $request)
    {
        $imagePath = null;
        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('public/product');
            $imagePath = basename($imagePath);
        }

        Product::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'image_path'  => $imagePath,
        ]);

        return redirect()->route('admin.product.index');
    }

    // 商品詳細
    public function show(Product $product)
    {
        return view('admin.product.show', compact('product'));
    }

    // 商品更新処理
    public function update(UpdateProductRequest $request, Product $product)
    {
       $imagePath = $product->image_path;

    if ($request->hasFile('image_path')) {
        $imagePath = $request->file('image_path')->store('public/product');
        $imagePath = basename($imagePath);
    }
    
        $product->update([
            'category_id' => $request->category_id,
            'name'  => $request->name,
            'price' => $request->price,
            'image_path'  => $imagePath,
        ]);
        return redirect()->route('admin.product.index');
    }

    // 商品削除処理
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.product.index');
    }
}
