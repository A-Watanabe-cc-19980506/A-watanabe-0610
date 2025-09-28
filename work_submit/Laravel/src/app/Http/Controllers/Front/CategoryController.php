<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
  public function show(Category $category)
  {
    $products = $category->products()->with('category')->orderByDesc('id')->get();
    return view('front.categories.show', compact('category','products'));
  }
}
