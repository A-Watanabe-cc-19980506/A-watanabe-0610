<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;

class AdminController extends Controller
{
  public function index(){
    return redirect()->route('index');
  }
}