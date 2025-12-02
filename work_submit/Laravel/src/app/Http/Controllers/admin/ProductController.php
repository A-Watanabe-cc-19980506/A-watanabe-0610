<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\RegistProductRequest;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * 
     */
    public function index()
    {
        $products = Product::with('category')->orderBy('id', 'asc')->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * 
     */
    public function create()
    {
        $categories = Category::all();
        $products = Product::with('category')->get();
        return view('admin.products.create', compact('categories', 'products'));
    }

    /**
     * 
     */
    public function store(RegistProductRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', '商品を登録しました。');
    }

    /**
     * 
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * 
     */
    public function update(RegistProductRequest $request, Product $product)
    {
        $data = $request->only(['name', 'price','category_id']);

        
        if ($request->hasFile('image')) {

          
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index') ->with('success', '商品を更新しました。');
    }

    /**
     * 
     */
    public function destroy(Product $product)
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', '商品を削除しました。');
    }
}