<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    // 商品一覧
    public function index()
    {
        $products = Product::with('category')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    // 商品追加フォーム
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // 商品登録処理　　　
    public function store(RegistProductRequest $request)
    {
        $validated = $request->validated();

        $product = new Product();
        $product->category_id = $validated['category_id'];
        $product->product_name = $validated['product_name'];
        $product->price = $validated['price'];

        // 画像保存
        if ($request->hasFile('image_path')) {
            $file = $request->file('image_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/products', $filename);
            $product->image_path = 'products/' . $filename;
        }

        $product->save();

        return redirect()->route('admin.products.index')
            ->with('success', '商品を登録しました。');
    }

    // 商品更新処理
    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validated();

        $product->category_id = $validated['category_id'];
        $product->product_name = $validated['product_name'];
        $product->price = $validated['price'];

        // 画像更新
        if ($request->hasFile('image_path')) {
            $file = $request->file('image_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/products', $filename);
            $product->image_path = 'products/' . $filename;
        }

        $product->save();

        return redirect()->route('admin.products.index')
            ->with('success', '商品を更新しました。');
    }

    // 商品詳細
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    // 商品削除
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', '商品を削除しました。');
    }
}
