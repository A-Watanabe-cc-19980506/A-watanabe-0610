<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    //トップ画面表示
    public function index()
    {
        return view('product.index');
    }
}
