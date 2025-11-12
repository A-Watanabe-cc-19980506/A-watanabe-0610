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
            $path = $request->file('image_path')->store('images', 'public');
            $validated['image_path'] = $path;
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

    public function update(Request $request, $id)
    {

        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|integer|digits_between:1,9',
            'category_id' => 'required|exists:categories,id',
        ], [
            'name.required' => '商品名は必ず入力してください。',
            'name.max' => '商品名は255文字以内で入力してください。',
            'price.required' => '価格は必ず入力してください。',
            'price.integer' => '価格は数値で入力してください。',
            'price.digits_between' => '価格は1桁から9桁の間で指定してください。',
            'category_id.required' => 'カテゴリは必ず入力してください。',
            'category_id.exists' => '存在しないカテゴリです。',
        ]);

        $product = Product::findOrFail($id);
        $product->name = $request->input('name');
        $product->price = $request->input('price');
        $product->save();

        return redirect()->route('admin.products.index');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete(); 

        return redirect()->route('admin.products.index')
                        ->with('success', '商品を削除しました。');
    }
}
