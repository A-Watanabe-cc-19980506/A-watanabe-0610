<?php

namespace App\Http\Controllers\login;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SignupController extends Controller
{
    //
	public function signup(){
		return view('login.signup');
	}
	public function confirm(){
		return view('login.confirm');
	}
	public function finish(){
		return view('login.finish');
	}
}
