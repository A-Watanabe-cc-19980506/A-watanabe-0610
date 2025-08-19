<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    // トップページを表示するメソッド
    public function index()
    {
        // user.home という Blade を返す
        return view('user.home');
    }
}