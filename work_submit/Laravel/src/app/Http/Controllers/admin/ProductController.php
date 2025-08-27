<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    // 一覧画面
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.products.index', compact('products'));
    }

    // 新規作成フォーム
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // 登録処理
    public function store(StoreProductRequest $request)
    {
        $data = $request->only(['name', 'price', 'category_id']);

        if ($request->hasFile('image_path')) {
            $data['image_path'] = $request->file('image_path')->store('products', 'public');
        }

        Product::create($data);
        return redirect()->route('admin.products.index');
    }

    // 編集フォーム
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    // 更新処理
    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $validatedData = $request->validated();

        $product->update([
            'name' => $validatedData['name'],
            'price' => $validatedData['price'],
        ]);

        return redirect()->route('admin.products.index');
    }

    // 削除処理
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', '商品を削除しました。');
    }
}