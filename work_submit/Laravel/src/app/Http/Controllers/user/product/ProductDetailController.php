<?php

namespace App\Http\Controllers\user\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductDetailController extends Controller
{
    public function detailView($id)
    {
        $products = Product::find($id)->toArray();
        return view('user.product.detail', compact('products'));
    }
}
