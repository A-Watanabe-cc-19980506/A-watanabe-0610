<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\Admin\ProductAddRequest;
use App\Models\Product;

class ProductController extends Controller
{
    public function showAddForm()
    {
        $categories = Category::all();
        return view('admin.product.add', compact('categories'));
    }

    // 登録処理
    public function add()
    {
        $data = session('add');

        if (!$data) {
            return redirect()->route('admin.product.add');
        }

        Product::create([
            'name' => $data['name'],
            'price' => $data['price'],
            'image_path' => $data['image_path'],
        ]);

        session()->forget('add');
        // return redirect()->route('admin.product.index');
        return view('admin.product.index');
    }

    public function showIndex()
    {
        if (!session()->has('add')) {
            return redirect()->route('showAddForm');
        }

        return view('index');
    }

      // エラーがあった場合はエラーメッセージ出してリダイレクト
    public function confirm(ProductAddRequest $request)
    {
        session(['register' => $request->validated()]);

        return view('index');
    }
    

}
