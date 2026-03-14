<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

class UserController extends Controller {
  public function user() {
    return view('user.user');
  }
}