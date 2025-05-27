<?php
namespace App\Http\Controllers;
use App\Http\Requests\RegistProductRequest;
class RegisterController extends Controller
{
    public function showRegisterForm(RegistProductRequest $request)
    {
        if (!$request->has('confirm')) {
        // それ以外はセッションの入力データをクリア
        $request->session()->forget('user_data');
    }
        return view("register");
    }
}