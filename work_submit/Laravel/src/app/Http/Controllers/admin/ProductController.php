<?php

namespace App\Http\Controllers\admin;
use App\Models\Product;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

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

  public function store(StoreProductRequest $request)
    {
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
    public function show(Product $product)
    {
        return view('admin.product.show', compact('product'));
    }
    public function update(UpdateProductRequest $request)
    {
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