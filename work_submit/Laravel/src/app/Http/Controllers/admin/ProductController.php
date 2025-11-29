<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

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
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'product_name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'image_path' => 'nullable|image|max:2048',
        ]);

        $product = new Product();
        $product->category_id = $request->category_id;
        $product->product_name = $request->product_name;
        $product->price = $request->price;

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

    // 商品編集フォーム
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // 商品更新処理
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'product_name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'image_path' => 'nullable|image|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $product->category_id = $request->category_id;
        $product->product_name = $request->product_name;
        $product->price = $request->price;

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
