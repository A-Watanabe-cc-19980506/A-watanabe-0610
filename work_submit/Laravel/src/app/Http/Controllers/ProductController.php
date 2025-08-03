<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
public function show($id)
{
    $product = Product::findOrFail($id);
    return view('product.detail', compact('product'));
}
}