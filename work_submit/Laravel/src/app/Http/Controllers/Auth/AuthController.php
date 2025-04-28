<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller; 


class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); 
    }
    public function login(Request $request)
    {
        // ログイン処理
    }
}
