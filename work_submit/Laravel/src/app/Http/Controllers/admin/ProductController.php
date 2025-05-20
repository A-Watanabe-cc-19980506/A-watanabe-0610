<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Session;

use Illuminate\Support\Facades\Auth;

use Log;

class ProductController extends Controller
{
    public function add()
    {
        return view('admin.product.add');
        // $categories = Category::all()->toArray();
        // return view('admin.product.add', compact('categories'));
    }

    public function addValidation(RegistProductRequest $request)
    {
        $image = $request->file('image_path');
        $request->image_path = $image->store('public/img');
        $products = new Product();
        $products->name = $request->name;
        $products->price = $request->price;
        $products->image_path = $request->image_path;
        $products->category_id = $request->category_id;
        $products->save();

        $productsAll = Product::all();

        return view('admin.product.list_p', ['products' => $productsAll]);
    }

    public function softdelete(request $request)
    {
        Product::where('id', $request->p_id)->delete();
        return redirect()->route('admin.product.list_p.redirect');
    }

    public function redirect()
    {
        DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->get();
        $productsAll = Product::all();
        return view('admin.product.list_p', ['products' => $productsAll]);
    }

    public function detail($id)
    {
        DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->get();
        $products = Product::find($id);

        return view('admin.product.detail', ['products' => $products]);
    }

    public function update(RegistProductRequest $request, $id)
    {
        $products = Product::find($id);
        $products->update($request->all());
        return redirect()->route('admin.product.list_p.redirect');
    }

    public function favorite(Request $request)
    {
        $user_id = Auth::user()->id;
        $product_id = $request->product_id;
        $already_liked = Favorite::where('user_id', $user_id)->where('product_id', $product_id)->first();

        if (!$already_liked) {
            $favorites = new Favorite;
            $favorites->product_id = $product_id;
            $favorites->user_id = $user_id;
            $favorites->save();
        } else {
            Favorite::where('product_id', $product_id)->where('user_id', $user_id)->delete();
        }
        return response()->json();
    }

    public function category($category_id)
    {
        $products = Product::where('category_id', $category_id)->get();

        return view('admin.category', ['products' => $products, 'category_id' => $category_id]);
    }
}