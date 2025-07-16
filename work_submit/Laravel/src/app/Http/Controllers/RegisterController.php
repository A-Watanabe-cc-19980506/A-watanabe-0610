<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;

class RegisterController extends Controller
{
    //登録画面
    public function register()
    {
        return view('user.register');
    }
    public function confirm(RegisterRequest $request)
    {
        //確認画面
        $validated = $request->validated();
        session()->put('userData', $validated);

        return view('user.confirm', ['data' => $validated]);
    }

    public function complete(Request $request)
    {
        $data = session('userData');
        if (!$data) {
            return redirect()->route('register')->with('error', 'セッションが切れました。もう一度最初からやり直してください。');
        }

        $data['password'] = Hash::make($data['password']);

        $data['role'] = User::ROLE_USER;

        User::create($data);

        $request->session()->forget('userData');
        return view('user.complete');
    }
}
