<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
  //商品追加画面
  public function add(){
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));
  }

  public function store(Request $request)
  {
    //バリデーション
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|max:255',
        'price' => 'required|integer|digits_between:1,9',
        'image_path' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ],[], $this->attributes());

    // 画像アップロード
    if ($request->hasFile('image_path')) {
        $imagePath = $request->file('image_path')->store('public/images');
        $imagePath = str_replace('public/', 'storage/', $imagePath);
    }

    // データ保存
    Product::create([
        'category_id' => $request->category_id,
        'name' => $request->name,
        'price' => $request->price,
        'image_path' => $imagePath ?? null,
    ]);

    return redirect()->route('admin.product.list');

  }

  public function attributes()
  {
    return[
      'category_id' => 'カテゴリ',
      'name' => '商品名',
      'price' => '商品価格',
      'image_path' => '商品画像',
    ];
  }

  //商品一覧画面
  public function list()
  {
    $products = Product::with('category')->get();
    return view('admin.product.list', compact('products'));
  }

  //詳細
  public function detail($id)
  {
    $product = Product::with('category')->findOrFail($id);
    return view('admin.product_detail', compact('product'));
  }

  // 商品削除 
  public function delete($id)
  {
    $product = Product::findOrFail($id);

    if ($product->image_path && Storage::exists(str_replace('storage/', 'public/', $product->image_path))) {
        Storage::delete(str_replace('storage/', 'public/', $product->image_path));
    }

    $product->delete();

    return redirect()->route('admin.product.list')->with('success', '商品を削除しました。');
  }

  public function update(Request $request, $id)
  {
    $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|integer|digits_between:1,9',
    ],[], $this->attributes());

    $product = Product::findOrFail($id);

    $product->name = $request->name;
    $product->price = $request->price;

    $product->save();

    return redirect()->route('admin.product.list')->with('success', '商品情報を更新しました。');
  }
}



