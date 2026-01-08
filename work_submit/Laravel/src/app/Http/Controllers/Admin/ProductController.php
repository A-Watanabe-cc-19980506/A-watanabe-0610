<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'category_id' => ['required', 'exists:categories,id'],
        'name'        => ['required', 'max:255'],
        'price'       => ['required', 'numeric', 'digits_between:1,9'],
        'image'       => ['required', 'image'],
    ]);

    $path = $request->file('image')->store('products', 'public');

    Product::create([
        'category_id' => $validated['category_id'],
        'name'        => $validated['name'],
        'price'       => $validated['price'],
        'image_path'  => $path,
    ]);

    return redirect()->route('admin.products.index');
}
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product    = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'max:255'],
            'price'       => ['required', 'numeric', 'digits_between:1,9'],
            'image'       => ['nullable', 'image'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image_path = $path;
        }

        $product->category_id = $validated['category_id'];
        $product->name        = $validated['name'];
        $product->price       = $validated['price'];
        $product->save();

        return redirect()->route('admin.products.index');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products.index');
    }
}

