<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;



class ProductController extends Controller
{
    public function create(){

        $categories = Category::all();
        return view('admin.products.add', compact('categories'));
    }
    public function index(){
        $products = Product::get();
        $categoryNames = Category::CATEGORY_NAMES;
        return view('admin.products.all', compact('products', 'categoryNames'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreProductRequest $request){
        try{
            $validatedData = $request->validated();

            if ($request->hasFile('image_path')) {
                $validatedData['image_path'] = $request->file('image_path')->store('products', 'public');
            }

            Product::create($validatedData);
            return redirect()->route('admin.products.index')
            ->with('success_message', '商品を登録しました。');
        }catch (\Exception $e) {
            return redirect()->route('admin.products.index');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id){
        try {
            $product = Product::findOrFail($id);
            $categoryNames = Category::CATEGORY_NAMES;
            return view('admin.products.edit', compact('product', 'categoryNames'));
        } catch (\Exception $e) {
            return redirect()->route('admin.products.index')
                ->with('error_message', '商品が見つかりません。');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProductRequest $request, $id){
        try{
            $validatedData = $request->validated();
            $product = Product::findOrFail($id);
            if ($request->hasFile('image_path')) {
                $validatedData['image_path'] = $request->file('image_path')->store('products', 'public');
            }
            $product->update($validatedData);
            return redirect()->route('admin.products.index')
                ->with('success_message', '商品を更新しました。');
        }catch (\Exception $e) {
            return redirect()->route('admin.products.index')
            -with('error_message', '商品更新に失敗しました。');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id){
        try {
            $product = Product::findOrFail($id);
            $product->delete();

            return view('admin.products.index')
                ->with('success_message', '商品を削除しました。');
        } catch (\Exception $e) {
            return redirect()->route('admin.products.index')
            ->with('error_message', '商品削除に失敗しました。');
        }
    }
}

