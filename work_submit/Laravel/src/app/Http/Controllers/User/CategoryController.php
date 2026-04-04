<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller {
  public function show(Category $category) {
    $products = $category->products;
    
    return view('categories.show', compact('category', 'products'));
  }
    
}