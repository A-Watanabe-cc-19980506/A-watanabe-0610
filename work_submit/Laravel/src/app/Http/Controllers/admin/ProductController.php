<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function add()
  {
    $categories = Category::all()->toArray();
    return view('admin.product.add', compact('categories'));
  }

  public function addcomplete(Request $request)
  {
    $request->validate([
      'name' => 'required|max:255',
      'price' => 'required|digits_between:1,9',
      'image_path' => 'required',
      'category_id' => 'required|exists:categories,id',
    ]);

    $product = new Product();
    $product->name = $request["name"];
    $product->price = $request["price"];
    $product->image_path = $request->file('image_path')->store('public/product_image');

    $product->image_path = str_replace('public/product_image', '', $product->image_path);

    $product->category_id = $request["category_id"];
    $product->save();

    $products = Product::all();
    return view('admin.product', compact('products'));
  }

  public function product()
  {
    $products = Product::all();
    return view('admin.product', compact('products'));
  }

  public function detail($id)
  {
    $products = Product::find($id);
    $image = Product::all();

    return view('admin.product.detail', compact('products'));
  }

  public function update(Request $request, $id)
  {
    $products = Product::find($id);

    $request->validate([
      'name' => 'required|max:255',
      'price' => 'required|digits_between:1,9',
    ]);

    $products->update([
      "name" => $request->name,
      "price" => $request->price
    ]);

    return redirect()->route('admin.product');
  }

  public function destroy($id)
  {
    $products = Product::find($id);
    $products->destroy($id);

    return redirect()->route('admin.product');
  }
}
