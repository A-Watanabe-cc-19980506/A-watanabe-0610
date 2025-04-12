<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\RegistProductRequest;
use Illuminate\Support\Facades\Auth;



class ProductController extends Controller
{
  public function add(){

    $user = Auth::user();
    if(!$user || $user->role !== 1){
        return redirect()->route('work.index');
    }
    
    $categories = Category::all()->toArray();
    return view('admin.product.add', compact('categories'));
  }

  public function create(RegistProductRequest $request)
  {
      $path = $request->file('image_path')->store('public/images');
      $relativePath = str_replace('public/', '', $path);

      session([
        'category_id' =>$request -> input('category_id'),
        'name' => $request -> input('name'),
        'price' => $request -> input('price'),
        'image_path' => $relativePath,
      ]);
      Product::create([
        'category_id' => session('category_id'),
        'name' => session('name'),
        'price' => session('price'),
        'image_path' => session('image_path'),
      ]);
      session()->forget([
        'category_id',
        'name',
        'price',
        'image_path',
      ]);
      
      return redirect()-> route('admin.product.index');
  }

  public function index(){

    $user = Auth::user();
    if(!$user || $user->role !== 1){
        return redirect()->route('work.index');
    }

    $products = Product::all();
    return view('admin.product.index', compact('products'));
  }

  public function detail($id){
    
    $user = Auth::user();
    if(!$user || $user->role !== 1){
        return redirect()->route('work.index');
    }

    $product = Product::with('category')->findOrFail($id);
    return view('admin.product.detail', compact('product'));
  }

  public function update(RegistProductRequest $request,$id){
    $product = Product::findOrFail($id);
    $product->update($request->all());
    return redirect()->route('admin.product.index');
  }

  public function productDelete($id){
    $product = Product::findOrFail($id);
    $product->delete();
    
    return redirect()->route('admin.product.index');
    }
}
