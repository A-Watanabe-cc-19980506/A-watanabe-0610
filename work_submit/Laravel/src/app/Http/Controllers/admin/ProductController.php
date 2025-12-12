<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\RegistProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(RegistProductRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image_path')) {
            $validated['image_path'] = $request->file('image_path')->store('images', 'public');
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
                        ->with('success', '商品を登録しました。');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, $id)
    {
        $validated = $request->validated();
        $product = Product::findOrFail($id);

        if ($request->hasFile('image_path')) {
            $validated['image_path'] = $request->file('image_path')->store('images', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
                        ->with('success', '商品を更新しました。');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete(); 

        return redirect()->route('admin.products.index')
                        ->with('success', '商品を削除しました。');
    }

    public function show(Product $product)
    {
        $user = Auth::user();

        return view('products.show', [
            'product' => $product,
            'user' => $user,
        ]);
    }
}
