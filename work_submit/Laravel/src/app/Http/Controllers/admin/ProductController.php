<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Product;


class ProductController extends Controller
{
// 登録画面の表示
  public function see(){
    // $categories = Category::all()->toArray();
    // return view('admin.product.add', compact('categories'));
    return view('admin.product.add');
  }
// 登録処理
   public function add(ProductRequest $request)
    {
    $validated = $request->validated();
// データベースに登録
    Product::create($validated);

    return redirect()->route('admin.index');
    }

public function product_post(ProductRequest $request)
  {
    $validated = $request->validated();


     // 画像ファイルの保存処理
    if ($request->hasFile('image_path')) {
        $image = $request->file('image_path');
        $path = $image->store('public/products');
        $validated['image_path'] = str_replace('public/', 'storage/', $path);
    }
    // 商品データの登録
    Product::create($validated);

    // 登録後は管理画面トップや商品一覧へリダイレクト
    return redirect()->route('admin.product');
  }

  public function product(){
    $products = Product::all(); 
    return view('admin.product.product', ['products' => $products]);
  }
// 削除
  public function delete($id)
{
    Product::findOrFail($id)->delete();
    return response()->json(['success' => true]);
}
// 詳細表示
public function product_detail($id)
{
    $product = Product::findOrFail($id);
    return view('admin.product.detail', ['product' => $product]);
}
// 更新
public function update(ProductUpdateRequest $request, $id)
{
    $product = Product::findOrFail($id);

    $product->update($request->only(['name', 'price']));

    return redirect()->route('admin.product');
}

public function notification(){
    return view('admin.notification');
  }

public function notification_add(){
    return view('admin.notification.add');
  }

  public function notification_post(){
    return view('admin.notification.post');
  }
  
public function notification_detail(){
    return view('admin.notification.detail');
  }

}
