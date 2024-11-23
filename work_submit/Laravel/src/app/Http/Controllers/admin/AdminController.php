<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

class AdminController extends Controller
{
  // 管理者用トップ画面を表示
  public function index()
  {
    return view('admin.index');
  }
}
