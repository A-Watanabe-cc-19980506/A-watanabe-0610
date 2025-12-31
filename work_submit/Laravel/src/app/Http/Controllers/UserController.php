<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('user.user_index'); // ここに作った一般ユーザー用トップ画面
    }
}