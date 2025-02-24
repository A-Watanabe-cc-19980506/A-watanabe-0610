<?php

namespace App\Http\Controllers\registration;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Exception;
use Illuminate\Support\Facades\Log;


class RegisterController extends Controller
{
    // 登録画面遷移処理
    public function register(Request $request)
    {
        $validated = $request->session()->get('validated', []);
        return view('registration.register', compact('validated'));
    }

    // 会員登録バリデーション
    public function check(CheckRequest $request)
    {
        $validated = $request->validated();
        session()->put('validated', $validated);
        return view('registration.check', compact('validated'));
    }

    public function complete(Request $request)
    {
        if ($request->input('back') === 'back') {
            return redirect()->route('register')->withInput();
        }
        $validated = $request->session()->get('validated');
        try {
            User::create([
                'last_name_kana' => $validated['last_name_kana'],
                'first_name_kana' => $validated['first_name_kana'],
                'last_name_kanji' => $validated['last_name_kanji'],
                'first_name_kanji' => $validated['first_name_kanji'],
                'email' => $validated['email'],
                'email_verified_at' => null,
                'password' => Hash::make($validated['password']),
                'role' => User::ROLE_USER,
                'remember_token' => null
            ]);
            return view('registration.complete');
        } catch (Exception $e) {
            // catchに入ったらログにエラー内容出力
            Log::error('An error occurred: ' . $e->getMessage());
            return back();
        }
    }
}
