<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view("login");
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required']
            ],
            [
                'email.required' => 'メールアドレスは必ず入力してください。',
                'password.required' => 'パスワードは必ず入力してください。',
            ]
        );
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $value = DB::table('users')->where('email', $request->email)->value('role');
            if ($value == 1) {
                return redirect('admin/index');
            } else {
                return redirect('top');
            }
        }
        return back()->withErrors([
            'login_error' => '入力された情報に誤りがあります。',
        ])->withInput();
    }

    public function logout()
    {

    }

}