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

        if (!Auth::check() || Auth::user()->role != '1') {
            return redirect()->route('shop')
                ->withErrors(['authorization' => 'この操作を実行する権限がありません。']);
        }
        $categories = Category::all();
        return view('admin.product.add', compact('categories'));
    }
    public function index(){
        
        if (!Auth::check() || Auth::user()->role != '1') {
            return redirect()->route('shop')
                ->withErrors(['authorization' => 'この操作を実行する権限がありません。']);
        }
        $products = Product::get();
        return view('admin.product.all', compact('products'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreProductRequest $request)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('image_path')) {
            $validatedData['image_path'] = $request->file('image_path')->store('products', 'public');
        }

        Product::create($validatedData);

        // $categories = Category::all()->toArray();
        // return view('admin.product.add', compact('categories'));
        return redirect()->route('admin.product')
        ->with('success_message', '商品を登録しました。');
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
        if (!Auth::check() || Auth::user()->role != '1') {
            return redirect()->route('shop')
                ->withErrors(['authorization' => 'この操作を実行する権限がありません。']);
        }
        try {
            $product = Product::findOrFail($id);
            return view('admin.product.edit', compact('product'));
        } catch (\Exception $e) {
            return redirect()->route('admin.product')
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
    public function update(UpdateProductRequest $request, $id)
    {
        $validatedData = $request->validated();
        $product = Product::findOrFail($id);
        if ($request->hasFile('image_path')) {
            $validatedData['image_path'] = $request->file('image_path')->store('products', 'public');
        }
        $product->update($validatedData);
        return redirect()->route('admin.product')
            ->with('success_message', '商品を更新しました。');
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

            return view('admin.product')
                ->with('success_message', '商品を削除しました。');
        } catch (\Exception $e) {
            return redirect()->route('admin.product')
                ->with('error_message', '商品削除に失敗しました。');
        }
    }
}

