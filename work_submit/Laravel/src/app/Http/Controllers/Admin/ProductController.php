<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // 商品追加画面
    public function create()
    {
        $categories = Category::all()->unique('name')->values();

        $product = new Product();
        return view('admin.product.create', compact('categories', 'product'));
    }

    // 商品登録処理
    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        // 画像アップロード
        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('public/images');
            $validated['image_path'] = str_replace('public/', 'storage/', $path);
        }

        Product::create($validated);

        return redirect()->route('admin.product.index')->with('success', '商品を登録しました。');
    }

    // 商品一覧画面
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.product.list', compact('products'));
    }

    // 商品詳細
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('admin.product.detail', compact('product'));
    }

    // 商品削除
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image_path && Storage::exists(str_replace('storage/', 'public/', $product->image_path))) {
            Storage::delete(str_replace('storage/', 'public/', $product->image_path));
        }

        $product->delete();

        return redirect()->route('admin.product.index')->with('success', '商品を削除しました。');
    }

    // 商品更新処理
    public function update(UpdateProductRequest $request, $id)
    {
        $validated = $request->validated();

        $product = Product::findOrFail($id);
        $product->update($validated);

        return redirect()->route('admin.product.index')->with('success', '商品情報を更新しました。');
    }
}