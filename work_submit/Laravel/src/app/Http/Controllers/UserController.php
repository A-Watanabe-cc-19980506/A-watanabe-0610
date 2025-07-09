<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\CheckRequest;
use App\Http\Requests\loginCheckRequest;
use App\Models\User;


class UserController extends Controller
{
    public function showlogin()
    {
        return view('login.login_form');
    }

    //ログイン
    public function login(LoginCheckRequest $request)
    {
            $validated = $request->validated();
        if (Auth::attempt($validated)) {
            $request->session()->regenerate();
            $users = DB::table('users')
                ->where('email', $request->email)
                ->value('role');
            if ($users == User::USERS) {
                return redirect('/'); //ユーザー
            } else
                return redirect('admin'); //管理者
        }

        return back()->withErrors([
            'login_err' => '入力された情報に誤りがあります。'
        ])->withInput();
    }

    public function showlogout()
    {
        Auth::logout();
        return redirect('/');

    }


    //@return View
    //新規登録
    public function register()
    {
        return view('login.register_form');
    }

    //登録情報確認
    public function confirm(CheckRequest $request)
    {
        $validated = $request->validated();
        $users = [
            'last_name_kana' => $request->last_name_kana,
            'first_name_kana' => $request->first_name_kana,
            'last_name_kanji' => $request->last_name_kanji,
            'first_name_kanji' => $request->first_name_kanji,
            'email' => $request->email,
            'password' =>Hash::make($request->input('password')),
            'role' => User::USERS,
        ];
        session()->put('users', $users);
        
        return view('login.confirm_form', ['users' => session()->get('users')]);

    }
    //登録完了
    public function completed(Request $request)
    {

        $usersData = session()->get('users');
        if (!$usersData) {
            return redirect('/register')->withErrors(['error' => 'セッションデータがありません']);
        }

        $user = new User();
        $user->fill($usersData);
        $user->save();


        // セッションを削除（不要な情報を保持しない）
        session()->forget('users');

        return view('login.completed_form');
    }

}

