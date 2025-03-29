<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Foundation\Bootstrap\RegisterProviders;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
  //商品登録画面
  public function add()
  {
    // $categories = Category::all()->toArray();
    // return view('admin.product.add', compact('categories'));
    return view('admin.product.add');
  }

  //商品一覧
  public function index()
  {
    return view('admin.product.index');
  }

  //商品登録
  public function register(RegistProductRequest $request)
  {
    //アップロードファイルのバリデーション
    $request->validate([
      'image_path' => 'required|file|max:2048|mimes:jpg,png',
    ]);

    //アップロードファイルを格納(product_imgフォルダ直下指定)
    $file = $request->file('image_path');
    $path = Storage::disk('public')->put('product_img', $file);

    //商品情報をテーブルに登録
    $product = new Product();
    $product->name = $request->name;
    $product->price = $request->price;
    $product->image_path = $path;
    $product->category_id = $request->category_id;
    $product->save();
    // return view('admin.product.index');
    return redirect('/admin/product');
  }

  //商品削除
  public function delete(string $id)
  {
    $product = Product::find($id);
    $product->delete();
    //再読み込み（リダイレクトとかのほうがいいかも）→　読み込みすると削除されるのでリダイレクト
    // return view('admin.product.index');
    return redirect('/admin/product');
  }

  // 商品詳細画面
  public function detail(Product $product)
  {
    //対象IDのクラスを引き渡しする
    return view('admin.product.detail', ['product' => $product]);
  }


  // 商品詳細更新機能
  public function update(UpdateProductRequest $request)
  {
    //商品情報内容(商品名と値段のみ)をテーブルにて更新
    $product = Product::find($request->id);
    $product->name = $request->name;
    $product->price = $request->price;
    $product->save();
    // return view('admin.product.index');
    return redirect('/admin/product');
  }
  
}
