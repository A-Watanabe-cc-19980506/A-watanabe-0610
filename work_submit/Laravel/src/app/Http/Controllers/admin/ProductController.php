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
     * 
     */
    public function index()
    {
        $products = Product::with('category')->orderBy('id', 'desc')->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * 
     * 
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * 
     * 
     */
    public function store(RegistProductRequest $request)
    {
        $data = $request->validated();

        // 
        if ($request->hasFile('image_path')) {
            $data['image_path'] = $request->file('image_path')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', '商品を登録しました。');
    }

    /**
     * 
     * 
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * 
     * 
     */
    public function update(RegistProductRequest $request, Product $product)
    {
        $data = $request->validated();

        
        if ($request->hasFile('image_path')) {
            
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $data['image_path'] = $request->file('image_path')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', '商品を更新しました。');
    }

    /**
     * 
     * 
     */
    public function destroy(Product $product)
    {
       
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', '商品を削除しました。');
    }
}
