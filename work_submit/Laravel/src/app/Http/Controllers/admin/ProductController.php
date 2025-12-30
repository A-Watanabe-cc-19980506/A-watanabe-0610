<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 商品一覧
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.products.index', compact('products'));
    }

    // 商品登録画面
    public function create()
    {
        $categories = Category::pluck('category', 'id');
        return view('admin.products.create', compact('categories'));
    }

    // 商品登録処理
    public function store(Request $request)
    {
        $request->validate(
            [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:999999999',
            'category_id' => 'required|exists:categories,id',
            'image_path' => 'required|image',
            ],
            [
            'name.required' => '商品名は必ず入力してください。',
            'name.max' => '商品名は255文字以内で入力してください。',
            'price.required' => '価格は必ず入力してください。',
            'price.min' => '価格は1桁から9桁の間で指定してください。',
            'price.max' => '価格は1桁から9桁の間で指定してください。',
            'image_path.required' =>'商品画像は必ず入力してください。'
            ]
        );

        $imagePath = $request->file('image_path')->store('products', 'public');

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image_path' => $imagePath,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', '商品を登録しました');
    }

    // 商品削除
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', '商品を削除しました');
    }

    public function show(Product $product)
{
    $categories = Category::pluck('category', 'id');
    return view('admin.products.show', compact('product', 'categories'));
}

public function update(Request $request, Product $product)
{
    // バリデーション
    $validator = Validator::make($request->all(), [
        'name'  => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
    ]);

    if ($validator->fails()) {
        return redirect()
            ->route('admin.products.update', $product)
            ->withErrors($validator)
            ->withInput();
    }

    $product->update([
        'name'  => $request->name,
        'price' => $request->price,
    ]);

    return redirect()
        ->route('admin.products.index')
        ->with('success', '商品を更新しました');
}}

