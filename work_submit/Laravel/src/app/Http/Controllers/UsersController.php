<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        // 認証成功
        return view('admin/user');
    }

    // 認証失敗
    return back()->withErrors([
        'email' => '入力された情報に誤りがあります。',
    ]);
}
}