<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Facade\FlareClient\Context\RequestContext;
use Illuminate\Http\Request;

// 登録画面
class ProductController extends Controller
{
  public function create()
  {
    $categories = Category::all();
    return view('admin.product.create',compact('categories'));
  }

  //商品登録処理
  public function store(RegistProductRequest $request)
  {
    $product = new Product();
    $product->category_id = $request->category_id;
    $product->name = $request->name;
    $product->price = $request->price;
    $product->image_path = $request->file('image_path')->store('/tmp', 'public');
    $product->save();

    return redirect()->route('admin.product.index');
  }

  // 一覧表示
  public function index(Request $request)
  {
    $products = Product::all();
    $categories = Category::all();
    return view('admin.product.index', compact('products','categories'));
  }

  //詳細更新画面
  public function edit($id)
    {
      $products =  Product::find($id); 
      $categories = Category::all();
      return view('admin.product.edit', compact('products','categories'));
    }

  //削除
  public function destroy($id)
  {
    $products = Product::find($id);
        // レコードを削除
        $products->delete();
    return redirect()->route('admin.product.index');
  }

  // 更新処理
  public function update(UpdateProductRequest $request, $id)
    {
        $products = Product::find($id);
        $updateProduct = $products->updateProduct($request, $products);
        return redirect()->route('admin.product.index');
    }


}