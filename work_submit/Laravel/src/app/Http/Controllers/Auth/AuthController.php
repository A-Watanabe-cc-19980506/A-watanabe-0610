<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\AuthenticateRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // ← Userモデルのuse宣言を追加
use App\Models\Product;
use Illuminate\Support\Facades\Hash; // パスワードのハッシュ化に必要


class AuthController extends Controller
{
    /**
     * ログイン画面を表示
     */
    public function showLoginForm()
    {
        return view('auth.login'); // `resources/views/auth/login.blade.php` を表示
    }

    /**
     * ログイン処理
     */
    public function login(Request $request)
    {
        // バリデーション
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // 認証処理
        if (Auth::attempt($request->only('email', 'password'))) {
            if (Auth::user()->role == 1) {
                return redirect()->intended('/admin'); // 管理者用のページ
            } else {
                return redirect()->intended('/index'); // 一般ユーザー用のページ
            }
        }

        // 認証失敗時
        return back()->withErrors(['email' => '入力された情報に誤りがあります。'])->withInput();
    }

    public function information()
    {
        return view('auth/product/information');
    }

    /**
     * ログアウト処理
     */
    public function destroy()
    {
        Auth::logout();
        return redirect('index');
    }

    public function index()
    {
        $user_id = Auth::id();
        $products = Product::all(); // 全ての商品を取得
    
        // お気に入りの商品だけを取得
        $favoriteProducts = Product::whereIn('id', function ($query) use ($user_id) {
            $query->select('product_id')
                  ->from('favorites')
                  ->where('user_id', $user_id);
        })->get();
        return view('index',compact('products','favoriteProducts'));
    }


    public function showRegister()
    {
        return view('auth.register');
    }

    public function registerConfirm(AuthenticateRequest $request)
    {


        // 入力データを次の画面へ渡す
        $input = $request->all();
        session()->flash('form_data', [
            'last_name_kana' => $request->input('last_name_kana'),
            'first_name_kana' => $request->input('first_name_kana'),
            'last_name_kanji' => $request->input('last_name_kanji'),
            'first_name_kanji' => $request->input('first_name_kanji'),
            'email' => $request->input('email'),
        ]);
        return view('auth.register_confirm', compact('input'));
    }

    public function registerComplete(Request $request)
    {

        $user = User::create([
            'last_name_kanji' => $request->last_name_kanji,
            'first_name_kanji' => $request->first_name_kanji,
            'last_name_kana' => $request->last_name_kana,
            'first_name_kana' => $request->first_name_kana,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 0,
        ]);

        return redirect()->route('register_complete');
    }

    public function showRegisterComplete()
    {
        return view('auth.register_complete');
    }
}
