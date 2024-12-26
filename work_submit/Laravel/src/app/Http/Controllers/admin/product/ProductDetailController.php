<?php

namespace App\Http\Controllers\admin\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductDetailController extends Controller
{
    public function detailView($id)
    {
        $products = Product::find($id)->toArray();
        return view('admin.product.detail', compact('products'));
    }
}
