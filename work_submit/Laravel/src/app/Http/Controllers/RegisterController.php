<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterFormRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // 入力画面
    public function register(Request $request)
    {
        $data = $request->session()->get('form', []);
        return view('register', compact('data'));
    }

    // 確認画面
    public function confirm(RegisterFormRequest $request)
    {
        $data = $request->validated();

        $sessionData = $data;
        $sessionData['password'] = Hash::make($data['password']);

        $request->session()->put('form', $sessionData);

        return view('confirm', compact('data'));
    }

    // 完了画面
        public function complete(Request $request)
    {
    $data = $request->session()->get('form');

    if (!$data) {
        return redirect()->route('register'); 
    }

    $data['role'] = User::USER;

    $user = User::create($data);
    
    $request->session()->forget('form');

    return view('complete');
    }   
}
