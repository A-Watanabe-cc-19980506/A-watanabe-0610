<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ListController extends Controller
{
    public function list(){
        return view('admin.product.list');
      }
}