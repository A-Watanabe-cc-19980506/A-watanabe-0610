<?php
namespace App\Http\Controllers;
use App\Http\Requests\RegistProductRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
class ConfirmController extends Controller
{
    public function showConfirmForm(RegistProductRequest $request)
    {
        session([
            'user_data' => [
                'last_name_kana' => $request->input('last_name_kana'),
                'first_name_kana' => $request->input('first_name_kana'),
                'last_name_kanji' => $request->input('last_name_kanji'),
                'first_name_kanji' => $request->input('first_name_kanji'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
            ]
        ]);
        // 確認画面を表示（POSTされた値を渡す）
        return view('confirm');
    }
    public function decision(RegistProductRequest $request)
    {
        $data = session('user_data');
        DB::table('users')->insert([
            'last_name_kana' => $data['last_name_kana'],
            'first_name_kana' => $data['first_name_kana'],
            'last_name_kanji' => $data['last_name_kanji'],
            'first_name_kanji' => $data['first_name_kanji'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => User::ROLE_user,
        ]);
        return redirect()->route('complete');
    }
}