<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    // ログイン画面表示
    public function showLogin(){
        if (Auth::check()){
            return view('auth.logout');
        }
        return view('auth.login');
    }

    public function login(LoginRequest $request){

        $credentials = $request->validated();
    }
}
