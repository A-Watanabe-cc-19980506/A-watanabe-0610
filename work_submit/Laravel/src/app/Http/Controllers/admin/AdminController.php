<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
  public function index(){
    if (!Auth::check() || !Auth::user()->is_admin) {
      return redirect('/');
    }
    return view('admin.index');
  }
}