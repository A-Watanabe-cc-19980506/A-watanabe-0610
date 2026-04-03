<?php

namespace App\Http\Controllers\login;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    //
	public function signin(){
		return view('login.signin');
	}

	public function verify(){

	// TODO: usertop/admin
	}
}
