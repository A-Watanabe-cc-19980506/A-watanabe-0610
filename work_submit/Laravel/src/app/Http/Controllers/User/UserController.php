<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class UserController extends Controller
{
    //home画面
    public function home(){
        return view('user.home');
    }
}