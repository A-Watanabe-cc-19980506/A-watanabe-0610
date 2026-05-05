<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;

class TopController extends Controller
{
  public function top()
  {
    $products = Product::with('category')->get();

    return view('top', compact('products'));
    }

}
