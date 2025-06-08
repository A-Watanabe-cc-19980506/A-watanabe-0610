<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // 商品一覧表示
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.products.index', compact('products'));
    }

    // 商品登録
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // 商品登録（DB保存）
    public function store(Request $request)
    {
        $messages = [
            'name.required'        => '商品名は必ず入力してください。',
            'price.required'       => '価格は必ず入力してください。',
            'price.max'            => '価格は1桁から9桁の間で指定してください。',
            'price.min'            => '価格は1桁から9桁の間で指定してください。',
            'category_id.required' => 'カテゴリは必ず入力してください。',
            'category_id.exists'   => '存在しないカテゴリです。',
            'image_path.image'     => '商品画像は画像ファイルを指定してください。',
        ];
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:999999999',
            'category_id' => 'required|exists:categories,id',
            'image_path' => 'nullable|image|max:2048',
        ], $messages);

        $product = new Product();
        $product->name = $validated['name'];
        $product->price = $validated['price'];
        $product->category_id = $validated['category_id'];
        $product->display_flg = 1;

        if ($request->hasFile('image_path')) {
            $file = $request->file('image_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/product_images', $filename);
            $product->image_path = 'storage/product_images/' . $filename;
        }
        $product->save();
        return redirect()->route('admin.products.index');
    }

    // 商品詳細表示
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.detail', compact('product'));
    }

    // 商品編集フォーム表示
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('products', 'categories'));
    }

    // 商品更新
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);
        $product = Product::findOrFail($id);
        $product->name = $validated['name'];
        $product->price = $validated['price'];
        $product->category_id = $validated['category_id'];
        $product->save();
        return redirect()->route('admin.products.index');
    }

    // 商品削除
    public function destroy($id) {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.products.index');
    }
}
