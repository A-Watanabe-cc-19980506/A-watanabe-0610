<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
  //管理者画面トップ表示
  public function index(){
    return view('admin.index');
  }
}
