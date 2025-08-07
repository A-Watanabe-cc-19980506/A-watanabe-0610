<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;

// ユーザー登録用のFormRequestをインポート
use App\Http\Requests\UserStoreRequest;

class RegisterController extends Controller
{
    // 登録フォームを表示
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * 入力内容の確認画面を表示
     *
     * @param UserStoreRequest $request 
     */
    public function confirm(UserStoreRequest $request)
    {
        $request->flash();
        $validated = $request->validated();

        Session::put('register_data', Arr::except($validated, ['password'])); // 画面表示用
        Session::put('register_password', $validated['password']); // 登録用に保存


        return view('auth.confirm', [
            'data' => Session::get('register_data')
        ]);
    }

    /**
     * 登録を完了し、データベースに保存
     *
     * @param UserStoreRequest $request 
     */
public function complete(Request $request) 
{
    $data = Session::get('register_data');
    if (!$data) {
        return redirect()->route('register');
    }

    $userData = $data;
    $userData['name'] = $data['last_name_kanji'] . $data['first_name_kanji'];

    $userData['password'] = Session::get('register_password'); 

    User::create([
    
        'name' => $userData['name'],
        'email' => $userData['email'],
        'password' => Hash::make($userData['password']),
        'last_name_kana' => $data['last_name_kana'],
        'first_name_kana' => $data['first_name_kana'],
        'last_name_kanji' => $data['last_name_kanji'],
        'first_name_kanji' => $data['first_name_kanji'],
        'role' => User::ROLE_GENERAL, // 一般ユーザー
    ]);

    Session::forget('register_data');
    Session::forget('register_password');

    return redirect()->route('complete')->with('success', '登録が完了しました！');
}
    public function completeSuccess()
    {
        return view('auth.complete');
    }
}
