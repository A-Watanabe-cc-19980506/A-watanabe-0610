<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class RegisterController extends Controller
{
    public function showRegisterForm(Request $request)
    {
        if (!$request->has('confirm')) {
        // それ以外はセッションの入力データをクリア
        $request->session()->forget('user_data');
    }
        return view("register");
    }
}