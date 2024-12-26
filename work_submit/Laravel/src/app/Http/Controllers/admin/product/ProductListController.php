<?php

namespace App\Http\Controllers\admin\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductListController extends Controller
{
    public function listView()
    {
        $products = Product::all()->toArray();
        return view('admin.product.list', compact('products'));
    }

    public function listDelete($id)
    {
        Product::find($id)->delete();
        return redirect()->route('admin.product.list');
    }
}
