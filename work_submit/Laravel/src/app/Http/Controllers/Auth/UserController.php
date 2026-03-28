<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Product;

class UserController extends Controller {
  public function user() {
    $products = Product::all();

    return view('user.index', compact('products'));
  }

  public function index() {
    $products = Product::all();
    
    return view('user.index', compact('products'));
  }
}