<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index() {
        $products = Product::whereNull('deleted_at')->get();
        return view('admin.product.index', compact('products'));
    }

    public function create() {
        return view('admin.product.create');
    }

    public function store(Request $request) {
    }

    public function show($id) {
        $product = Product::findOrFail($id);
        return view('admin.product.show', compact('product'));
    }

    public function update(Request $request, $id) {
    }

    public function destroy($id) {
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products.index');
    }
}

