<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\Admin\ProductAddRequest;

class ProductController extends Controller
{
    public function add()
    {
        $categories = Category::all();
        return view('admin.product.add', compact('categories'));
    }

    public function index()
    {
        return view('admin.product.index');
    }

    public function store(ProductAddRequest $request)
    {
        
    }

}
