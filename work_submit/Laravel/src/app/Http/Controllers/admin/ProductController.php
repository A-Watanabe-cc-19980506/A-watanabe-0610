<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Requests\RegistProductRequest;
use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Product::with('category')->get(); 
        return view('admin.product.index', compact('products')) ;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all(); 
        return view('admin.product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RegistProductRequest $request)
    {
        $imagePath = null;
        if($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('image','public');
        }

        Product::create([
        'product_name'    => $request->input('product_name'),
        'category_id'        => $request->input('category_id'),
        'price'           => $request->input('price'),
        'image_path'      => $imagePath, 
        ]);
       
        return redirect()->route('admin.product.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        $product->load('category');
        $categories = Category::all();
        return view('admin.product.show',compact('product','categories'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProductRequest $request, $id)
    {
        $product= Product::findOrFail($id);

        $product->product_name =$request->input('product_name');
        $product->price =$request->input('price');
        $product->save();

        return redirect()-> route('admin.product.index')->with('success', '商品詳細を更新しました。');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product ->delete();
        $product ->save();
        return redirect()->route('admin.product.index')->with('success', '商品を削除しました。'); 
    }
}
