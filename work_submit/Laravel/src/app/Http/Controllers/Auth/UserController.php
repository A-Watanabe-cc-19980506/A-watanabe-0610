<?php

namespace App\Http\Controllers\Auth;

class UserController extends Controller {
  public function user() {
    return view('user.user');
  }

  public function info() {
    return view('user.info');
  }
}