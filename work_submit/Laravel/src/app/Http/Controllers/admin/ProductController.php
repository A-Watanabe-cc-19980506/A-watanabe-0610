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

        // 画像アップロード処理
        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('images', 'public');
            $validated['image_path'] = $path;
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
                        ->with('success', '商品を登録しました。');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.products.show', compact('product', 'categories'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }


    public function update(Request $request, $id)
    {
        // バリデーション
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
        ]);

        // 商品を取得
        $product = Product::findOrFail($id);

        // 値を更新
        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->price = $request->price;

        $product->save();

        return redirect()->route('admin.products.index')
                        ->with('success', '商品情報を更新しました。');

    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete(); // ソフトデリート

        return redirect()->route('admin.products.index')
                        ->with('success', '商品を削除しました。');
    }
}
