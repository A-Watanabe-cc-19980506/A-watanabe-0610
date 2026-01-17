<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    public function showRegister(Request $request)
    {
        return view('auth.register');
    }

    // 確認画面
    public function confirm(RegisterRequest $request)
    {
        // データ取得
        $validated = $request->validated();
        // セッションに保存
        $request->session()->put('register_data', $validated);
        // 確認画面表示・$dataで渡す
        return view('auth.register_confirm',[
            'data' => $validated
        ]);
    }

    public function back(Request $request)
    {
        // 入力値をセッションに保存
        $request -> flash();
        $data = $request->session()->get('register_data');
    }

    // 登録完了
    public function complete(Request $request)
    {
        
        // 完了画面を表示
        return view('auth.register_complete');
    }
}

