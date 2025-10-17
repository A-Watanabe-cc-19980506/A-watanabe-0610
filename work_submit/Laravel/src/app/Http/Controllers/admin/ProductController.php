<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistProductRequest;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    // 商品一覧画面表示
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.product.index',compact('products'));
    }

    // 商品登録画面表示
    public function create()
    {
        $categories = Category::All();
        return view('admin.product.create', compact('categories'));
    }

    // 登録処理
    public function store(RegistProductRequest $request)
    {
        // バリデーション済みのデータを取得
        $validated = $request->validated();

        // 画像ファイル保存
        $path = $request->file('image_path')->store('public/products');
        $validated['image_path'] = $path;

        // 登録
        Product::create($validated);

        return redirect()->route('admin.products.index');
    }

    // 商品詳細画面表示
    public function show(Product $product)
    {
        return view('admin.product.show', compact('product'));
    }

    // 更新処理
    public function update(RegistProductRequest $request, Product $product)
    {
        // バリデーション済みのデータを取得
        $validated = $request->validated();

        // 更新処理
        $product->update($validated);

        return redirect()->route('admin.products.index');
    }

    // 削除処理
    public function destroy(Product $product)
    {
        // 論理削除
        $product->delete();

        return redirect()->route('admin.products.index');
    }
}
