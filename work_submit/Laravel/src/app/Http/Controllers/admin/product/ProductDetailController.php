<?php

namespace App\Http\Controllers\admin\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\RegistUpdateRequest;

class ProductDetailController extends Controller
{
    public function detailView($id)
    {
        $products = Product::find($id)->toArray();
        return view('admin.product.detail', compact('products'));
    }

    public function update(RegistUpdateRequest $request, $id)
    {
        $product = Product::find($id);
        $product->update($request->all());
        return redirect()->route('admin.product.list');
    }
}
