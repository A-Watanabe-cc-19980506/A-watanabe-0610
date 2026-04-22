<?php

namespace App\Http\Controllers\login;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SignupController extends Controller
{
	//
	public function signup(Request $request)
	{
		$input = $request->query('back') ? $request->session()->get('signup_input', []) : [];
		return view('login.signup', ['old' => $input]);
	}

	public function confirm(Request $request)
	{
		$input = $request->all();
		$errors = $this->validateInput($input);
		if (count($errors) > 0) {
			return redirect()->route('login.signup')->withErrors($errors)->withInput();
		}
		$request->session()->put('signup_input', $input);
		return redirect()->route('login.signup.confirm.view');
	}

	public function confirmView(Request $request)
	{
		$input = $request->session()->get('signup_input');
		return view('login.confirm', $input);
	}

	public function finish(Request $request)
	{
		$input = $request->session()->get('signup_input');

		User::create([
			'last_name_kana'	=> $input['seikana'],
			'first_name_kana'	=> $input['meikana'],
			'last_name_kanji'	=> $input['sei'],
			'first_name_kanji'	=> $input['mei'],
			'email'				=> $input['mail'],
			'password'			=> Hash::make($input['password']),
			'role'				=> 0,

		]);

		$request->session()->forget('signup_input');

		return view('login.finish');
	}


	private function validateInput($input)
	{
		$errors = [];

		$seiKana = $input["seikana"] ?? "";
		if ($seiKana === "" || $seiKana === null) {
			$errors["seikana"] = "セイは必ず入力してください。";
		} elseif (mb_strlen($seiKana) > 30) {
			$errors["seikana"] = "セイは30文字以内で入力してください。";
		} elseif (!preg_match("/^[ァ-ヶー]+$/u", $seiKana)) {
			$errors["seikana"] = "セイは全角カタカナで入力してください。";
		}

		$meiKana = $input["meikana"] ?? "";
		if ($meiKana === "" || $meiKana === null) {
			$errors["meikana"] = "メイは必ず入力してください。";
		} elseif (mb_strlen($meiKana) > 30) {
			$errors["meikana"] = "メイは30文字以内で入力してください。";
		} elseif (!preg_match("/^[ァ-ヶー]+$/u", $meiKana)) {
			$errors["meikana"] = "メイは全角カタカナで入力してください。";
		}

		$sei = $input["sei"] ?? "";
		if ($sei === "" || $sei === null) {
			$errors["sei"] = "姓は必ず入力してください。";
		} elseif (mb_strlen($sei) > 30) {
			$errors["sei"] = "姓は30文字以内で入力してください。";
		}

		$mei = $input["mei"] ?? "";
		if ($mei === "" || $mei === null) {
			$errors["mei"] = "名は必ず入力してください。";
		} elseif (mb_strlen($mei) > 30) {
			$errors["mei"] = "名は30文字以内で入力してください。";
		}

		$mail = $input["mail"] ?? "";
		if ($mail === "" || $mail === null) {
			$errors["mail"] = "メールは必ず入力してください。";
		} elseif (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
			$errors["mail"] = "ご入力いただいたメールは正しいメールアドレス形式ではありません。";
		} elseif (User::where("email", $mail)->exists()) {
			$errors["mail"] = "このメールアドレスはすでに使用されています。";
		}

		$password = $input["password"] ?? "";
		if ($password === "" || $password === null) {
			$errors["password"] = "パスワードは必ず入力してください。";
		} elseif (mb_strlen($password) < 7) {
			$errors["password"] = "パスワードは7~50文字で入力してください。";
		} elseif (mb_strlen($password) > 50) {
			$errors["password"] = "パスワードは7~50文字で入力してください。";
		}

		return $errors;
	}
}
