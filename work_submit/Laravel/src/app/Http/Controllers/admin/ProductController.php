<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  // $categories = Category::all()->toArray();
  // return view('admin.product.add', compact('categories'));
    // 商品登録画面
  public function create()
  {
      $categories = Category::all();
      return view('admin.product.add', compact('categories'));
  }

  // 商品登録処理 
  public function store(RegistProductRequest $request)
  {
    // 画像保存
    $path = $request->file('image')->store('products', 'public');

    // DB登録
    Product::create([
        'category_id' => $request->category_id,
        'name'        => $request->name,
        'price'       => $request->price,
        'image_path'  => $path,
    ]);

    // 一覧へ
    return redirect()->route('admin.products.index');
  }

    // 商品一覧
  public function index()
  {
    $products = Product::with('category')->get(); // カテゴリ情報も取得
    return view('admin.product.index', compact('products'));
  }

  //ControllerがDBを取りに行く役目
  public function edit($id)
  {
    $product = Product::with('category')->findOrFail($id);
    $categories = Category::all();
     

    return view('admin.product.product_edit', compact('product', 'categories'));
  }
  //更新
  public function update(RegistProductRequest $request, $id)
  {
    $request->validate([
        'name' => 'required|max:255',
        'price' => 'required|digits_between:1,9',
    ]);

    $product = Product::findOrFail($id);
    $product->name = $request->name;
    $product->price = $request->price;
    $product->save();

    return redirect()->route('admin.products.index');
  }

  //削除
  public function destroy($id)
  {
    $product = Product::findOrFail($id);
    $product->delete();

    return redirect()->route('admin.products.index');
  }

}
