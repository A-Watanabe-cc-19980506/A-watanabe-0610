<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;


class AdminController extends Controller
{
  public function index(){
    if ($user = auth()->user()) {
      if ($user->role == User::ROLE_ADMIN || $user->role == 1) {
        return view('admin.index', ['user' => $user]);
      } else {
        return redirect()->route('shop');
      }
    }
  }
}
