<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
   //登録画面
   public function create()
    {
        $categories = Category::all();

        return view('admin.products.create', compact('categories'));
    }
    //登録処理
    public function store(ProductRequest $request)
    {
        $path = $request->file('image')->store('products', 'public');
        //DBに保存
        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'image_path' => $path,
        ]);
        //保存後一覧表示
        return redirect()->route('products.index');
    }

    //一覧
    public function index()
    {
        $products = Product::with('category')->get();

        return view('admin.products.index', compact('products'));
    }
    //商品詳細面表示画
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('admin.products.detail', compact('product'));
    }
     //更新
    public function update(Request $request, $id)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
            'name' => 'required|max:255',
            'price' => 'required|integer|digits_between:1,9',
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
        ]);

        return redirect()->route('products.index');
    }

    //削除
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        $product->delete();
        
        return redirect()->route('products.index');
    }
}
