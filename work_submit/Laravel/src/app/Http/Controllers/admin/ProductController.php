<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Session;

use Illuminate\Support\Facades\Auth;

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

        $data = Product::all();

        return view('admin.product.list_p', ['data' => $data]);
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
        $data = Product::all();
        return view('admin.product.list_p', ['data' => $data]);
    }

    public function detail($id)
    {
        DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->get();
        $data = Product::find($id);

        return view('admin.product.detail', ['data' => $data]);
    }

    public function update(RegistProductRequest $request, $id)
    {
        $data = Product::find($id);
        $data->update($request->all());
        return redirect()->route('admin.product.list_p.redirect');
    }
}