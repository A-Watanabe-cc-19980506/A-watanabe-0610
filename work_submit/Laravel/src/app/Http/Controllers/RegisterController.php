<?php
namespace App\Http\Controllers;
use App\Http\Requests\RegistUserRequest;
class RegisterController extends Controller
{
    public function showRegisterForm(RegistUserRequest $request)
    {
        if (!$request->has('confirm')) {
        // それ以外はセッションの入力データをクリア
        $request->session()->forget('user_data');
    }
        return view("register");
    }
}