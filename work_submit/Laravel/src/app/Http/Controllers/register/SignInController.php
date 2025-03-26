<?php

namespace App\Http\Controllers\register;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;



class SignInController extends Controller
{
    public function sign_in(){
        return view('register.sign_in');
    }
}
