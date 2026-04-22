<?php

namespace App\Http\Controllers\login;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
	//
	public function signin()
	{
		return view('login.signin');
	}

	public function verify(Request $request)
	{

		$userInfo = [
			'email' => $request->input('mail'),
			'password' => $request->input('password'),
		];

		$errors = [];
		$mail = $userInfo["email"] ?? "";
		if ($mail === "" || $mail === null) {
			$errors["mail"] = "メールは必須です";
		}

		$password = $userInfo["password"] ?? "";
		if ($password === "" || $password === null) {
			$errors["password"] = "パスワードは必須です";
		}

		if (count($errors) > 0) {
			return back()->withErrors($errors)->withInput();
		}

		if (Auth::attempt($userInfo)) {
			$request->session()->regenerate();

			$user = Auth::user();

			if($user->role === 1){
				return redirect()->route('admin.index');
			} else{
				return redirect()->route('top');
			}
		}

		return back()->withErrors(['password' => '入力された情報に誤りがあります。'])->withInput();
	}

	public function signout(Request $request)
	{
		Auth::logout();
		$request->session()->invalidate();
		$request->session()->regenerateToken();
		return redirect()->route('top');
	}
}
