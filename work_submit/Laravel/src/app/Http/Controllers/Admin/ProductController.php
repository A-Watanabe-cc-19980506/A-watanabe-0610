<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product; 
use App\Models\Category;
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function create(){
        $categories = Category::all();
        return view('admin.product.create', compact('categories'));
    }

    public function store(RegistProductRequest $request){
        $image = $request->file('image_path');
        $product_image = $image->store('images', 'public');
        $product_image_path = 'images/' . basename($product_image);
        $product = new Product;
        $product->category_id = $request->input('category_id');
        $product->name = $request->input('name');
        $product->price = $request->input('price');
        $product->image_path = $product_image_path;
        $product->save();
        return redirect()->route('admin.product.list');
    }

    public function list(){
        $products = Product::all();
        return view('admin.product.list',compact('products'));
    }

    public function detail($productId) {
        $product = Product::with('category')->findOrFail($productId);
        return view('admin.product.detail', compact('product'));
    }

    public function update(UpdateProductRequest $request,$productId){
        $product = Product::find($productId);
        $product->name = $request->input('name');
        $product->price = $request->input('price');
        $product->save();
        return redirect()->route('admin.product.list');
    }

    public function delete($productId){
        $product = Product::find($productId);
        $product->delete();
        return redirect()->route('admin.product.list');
    }
}