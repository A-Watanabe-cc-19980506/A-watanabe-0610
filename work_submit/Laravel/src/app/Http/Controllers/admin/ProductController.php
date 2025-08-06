<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
  public function create(){
    $categories = Category::all()->toArray();
    return view('admin.product.create', compact('categories'));
  }

public function index(){
    $products = Product::with('category')->get();
    return view('admin.product.index', compact('products'));
  }

public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0|max:999999999',
            'image_path' => 'required|image|max:2048',
        ], [
            'category_id.exists' => '存在しないカテゴリです。',
            'name.required' => '商品名は必ず入力してください。',
            'price.required' => '価格は必ず入力してください。',
            'image_path.required' => '商品画像は必ず入力してください。',
            'price.max' => '価格は1桁から9桁の間で指定してください。',
        ]);

        $imagePath = null;
        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('products', 'public');
        }

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', '商品を登録しました');
    }

public function show($id){
    $product = Product::with('category')->findOrFail($id);
    return view('admin.product.show', compact('product'));
}
public function destroy($id){
    $product = Product::findOrFail($id);
    $product->delete();
    return redirect()->route('admin.products.index')->with('success', '商品を削除しました');
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|integer|min:1|max:999999999',
    ]);
    $product = Product::findOrFail($id);
    $product->name = $request->name;
    $product->price = $request->price;
    $product->save();

    return redirect()->route('admin.products.index');
}
}
