<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
  public function index(){

    $user = Auth::user();

    if(!$user || $user->role !== 1){
      return redirect()->route('work.index');
    }
  
    return view('admin.index');
  }
}
