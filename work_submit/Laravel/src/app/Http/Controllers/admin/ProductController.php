<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\AuthenticateRequest;
use App\Models\Product;

class ProductController extends Controller
{
  public function add(){
    $product = Product::latest()->get();
    return view('admin.product.add');
  }

  public function addProduct(AuthenticateRequest $request){

    return redirect()->route('admin.product.product');
  }

    public function product()
    {
      // $categories = Category::all()->toArray();
      // return view('admin.product.add', compact('categories'));
      return view('admin.product.product');
    }

    public function notificationAdd()
    {
      // $categories = Category::all()->toArray();
      // return view('admin.product.add', compact('categories'));
      return view('admin.product.notification.add');
    }

    public function notification()
    {
      // $categories = Category::all()->toArray();
      // return view('admin.product.add', compact('categories'));
      return view('admin.product.notification.index');
    }

    public function AdminIndex()
    {
      // $categories = Category::all()->toArray();
      // return view('admin.product.add', compact('categories'));
      return view('admin.product.adminindex');
    }
  }

