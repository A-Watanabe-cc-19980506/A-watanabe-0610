<?php
namespace App\Http\Controllers;
use App\Http\Requests\RegistUserRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    // ログイン画面
    public function showLoginForm()
    {
        return view("login");
    }
    // コンプリート画面
    public function showCompleteForm()
    {
        session()->forget('user_data');
        return view("complete");
    }
    // 会員登録画面
    public function showRegisterForm(RegistUserRequest $request)
    {
        if (!$request->has('confirm')) {
            // それ以外はセッションの入力データをクリア
            $request->session()->forget('user_data');
        }
        return view("register");
    }
    // 確認画面
    public function showConfirmForm(RegistUserRequest $request)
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
    // 登録ボタン
    public function decision(RegistUserRequest $request)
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
    // ログイン機能
    public function login(RegistUserRequest $request)
    {
        $validated = $request->validated();
        if (Auth::attempt($validated)) {
            $request->session()->regenerate();
            $value = DB::table('users')->where('email', $request->email)->value('role');
            if ($value == User::ROLE_admin) {
                return redirect('admin/index');
            } else {
                return redirect('/');
            }
        }
        return back()->withErrors([
            'login_error' => '入力された情報に誤りがあります。',
        ])->withInput();
    }
    // ログアウト機能
    public function logout(RegistUserRequest $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}