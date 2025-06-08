<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
    return view('auth.register.index');
    }
    public function index()
    {
        return view('auth.register.index');
    }

    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'last_name_kana'   => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
            'first_name_kana'  => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
            'last_name_kanji'  => 'required|max:30',
            'first_name_kanji' => 'required|max:30',
            'email'            => 'required|email|max:255|unique:users,email',
            'password'         => 'required|min:7|max:50',
        ],
        [
            'last_name_kana.required' => 'セイは必須です。',
            'last_name_kana.max'      => 'セイは30文字以内で入力してください。',
            'last_name_kana.regex'    => 'セイは全角カタカナで入力してください。',
            'first_name_kana.required' => 'メイは必須です。',
            'first_name_kana.max'      => 'メイは30文字以内で入力してください。',
            'first_name_kana.regex'    => 'メイは全角カタカナで入力してください。',
            'last_name_kanji.required' => '姓は必須です。',
            'last_name_kanji.max'      => '姓は30文字以内で入力してください。',
            'first_name_kanji.required' => '名は必須です。',
            'first_name_kanji.max'      => '名は30文字以内で入力してください。',
            'email.required'           => 'メールアドレスは必須です。',
            'email.email'              => '正しいメールアドレス形式で入力してください。',
            'email.max'                => 'メールアドレスは255文字以内で入力してください。',
            'email.unique'             => 'このメールアドレスはすでに使われています。',
            'password.required'        => 'パスワードは必須です。',
            'password.min'             => 'パスワードは7~50文字で入力してください。',
            'password.max'             => 'パスワードは7~50文字で入力してください。',
        ]);
         $request->session()->put('register_data', $validated);
        return view('auth.register.confirm', ['data' => $validated]);
    }

        public function complete(Request $request)
    {
        // セッションから登録データを取得
        $data = $request->session()->get('register_data');

        // nullチェック
        if (!$data) {
            return redirect()->route('register')->withErrors(['error' => '入力内容がありません。もう一度最初からやり直してください！']);
        }

        // 戻るボタンが押された場合
        if ($request->input('back') == '戻る') {
            unset($data['password']); // パスワードは除外
            return redirect()->route('register')->withInput($data);
        }

        // メアド重複チェック
        if (User::where('email', $data['email'])->exists()) {
            return redirect()->route('register')->withErrors(['email' => 'このメールアドレスは既に使われています']);
        }

        // DB保存
        User::create([
            'last_name_kana'   => $data['last_name_kana'],
            'first_name_kana'  => $data['first_name_kana'],
            'last_name_kanji'  => $data['last_name_kanji'],
            'first_name_kanji' => $data['first_name_kanji'],
            'email'            => $data['email'],
            'password'         => Hash::make($data['password']),
            'role'             => 0,
            'is_admin'         => 0,
        ]);

        $request->session()->forget('register_data');

        return view('auth.register.complete');
    }
}