<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterUpdateProduct extends Controller
{
 {
    
    public function store(RegistProductRequest $request)
    {
        $data = $request->validated(); 
        Product::create($data);

        return redirect()->route('products.index')->with('success', '商品を登録しました。');
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $product->update($data);

        return redirect()->route('products.index')->with('success', '商品を更新しました。');
    }
 }
}