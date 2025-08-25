<?php

namespace App\Http\Controllers\admin;
use App\Models\Product;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
  public function index()
    {
        $products = Product::all();
        return view('admin.product.index', compact('products'));
    }
  public function create()
  {
    $categories = Category::all();
    return view('admin.product.create', compact('categories'));

  }

  public function store(Request $request)
    {
      $request->validate([
          'name' => 'required|string|max:255',
          'price' => 'required|integer|min:0|max:999999999',
          'category_id' => 'required|exists:categories,id',
          'image_path' => 'required|image|max:2048',
      ],[
        'category_id.required' => 'カテゴリIDは必ず入力してください。',
        'category_id.exists' => '存在しないカテゴリです。',
    ]);
      Log::info('Product created in DB');
      // 画像を保存
      $path = $request->file('image_path')->store('products', 'public');

      Product::create([
          'name' => $request->name,
          'price' => $request->price,
          'category_id' => $request->category_id,
          'image_path' => '/storage/' . $path,
      ]);
      
      // 登録後、商品一覧にリダイレクト
      return redirect()->route('admin.product.index')->with('success', '商品を登録しました');
    }
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.product.show', compact('product'));
    }
    public function update(Request $request)
    {
    $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|integer|min:0|max:999999999',
    ]);

    $product = Product::findOrFail($request->id);
    $product->update($request->all());

    // 更新
    return redirect()->route('admin.product.index')->with('success', '更新しました');
  }

public function destroy($id)
{

    $product = Product::findOrFail($id);
    $product->delete();

    // 削除
    return redirect()->route('admin.product.index');
}

}