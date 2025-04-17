<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller; 
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller 
{
    
    //一覧
    public function list()
    {
        $product =Product::all();
        
        return view('admin.product.list',compact('product'));
    }
    
    //登録画面
    public function add()
    {
        $categories = Category::all();
        return view('admin.product.add',compact('categories'));
    }

    //登録処理
    public function store(RegistProductRequest $request)
    {
        
        $request->validated([
            'image_path'=>'required|file|mimes:jpg,png',
        ]);
        
        $image =$request->file('image_path');
        $path = Storage::disk('public')->put('product_img',$image);

        $product = new Product;
        $product-> category_id= $request-> category_id;
        $product-> name= $request-> name;
        $product-> price= $request-> price;
        $product-> image_path= $path;
        
        $product->save();
        return redirect()->route('admin.product.list');
    }
    //詳細画面
    public function detail($id)
    {
        $product = Product::with('category')->find($id);
        return view('admin.product.detail', compact('product'));
    }
    //更新
    public function update(UpdateProductRequest $request,$id)
    {
        $product = Product::find($id);
        $product->name = $request->name;
        $product->price = $request->price;
        $product->save();
        return redirect()->route('admin.product.list');
    }
    //削除
    public function destroy($id)
    {
        $product=Product::find($id);
        $product->delete();
        return redirect()->route('admin.product.list');
    }

    
}
