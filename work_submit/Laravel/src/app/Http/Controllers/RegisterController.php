<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\User;
use App\Http\Requests\RegisterRequest;

class RegisterController extends Controller
{
    /**
     * 会員登録フォームを表示する。
     *
     * 確認画面から「戻る」ボタンで遷移してきた場合は、
     * セッションの入力値をフォームに再表示する。
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function showRegister(Request $request):View
    {
        // 確認画面で戻るボタンで来たとき用のデータ取得
        $input = $request->session()->get('form_input');

        // 会員登録画面表示
        return view('auth.register', ['input' => $input]);
    }

    /**
     * 会員登録フォームの入力値を検証し、確認画面へリダイレクトする。
     *
     * RegisterRequestによるバリデーションを通過後、パスワードをハッシュ化する。
     * 検証済みの全入力値をセッションに保存し、確認画面表示用のルートへリダイレクトする。
     *
     * @param  \App\Http\Requests\RegisterRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function postConfirm(RegisterRequest $request): RedirectResponse
    {
        // バリデーション済みのデータを取得
        $validated = $request->validated();

        // パスワードをハッシュ化
        $validated['password'] = Hash::make($validated['password']);

        // セッションに保存
        $request->session()->put('form_input', $validated);

        // 確認画面表示ルートへリダイレクト
        return redirect()->route('register.showConfirm');
    }

    /**
     * 会員登録の確認画面を表示する。
     *
     * セッションに保存された入力内容を取得してビューに渡す。
     * セッションデータが存在しない場合（URL直打ちなど）は、入力フォームへリダイレクトする。
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showConfirm(Request $request) : View|RedirectResponse
    {
        // セッションから入力値を取得
        $input = $request->session()->get('form_input');

        // セッションにデータがない場合（直接URLを叩かれた場合など）は入力フォームへ戻す
        if (!$input) {
            return redirect()->route('register.form');
        }

        // 確認画面表示
        return view('auth.register_confirm', ['input' => $input]);
    }

    /**
     * ユーザーをデータベースに登録し、登録完了画面を表示する。
     *
     * 確認画面からのPOSTリクエストを受け、セッションデータを元にユーザーを作成・保存する。
     * 登録後、ユーザーをログイン状態にし、セッションデータを破棄して完了画面を表示する。
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function register(Request $request) : View|RedirectResponse
    {
        // セッションから入力値を取得
        $input = $request->session()->get('form_input');

        // セッションにデータがない場合（直接URLを叩かれた場合など）はフォームへ戻す
        if (!$input) {
            return redirect()->route('register.form');
        }

        // 一般ユーザーはrole:`0` を固定値として設定
        $input['role'] = User::ROLE_USER;

        // DBにユーザーを登録
        $user = User::create($input);

        // ログイン処理
        Auth::login($user);

        // セッションデータ破棄
        $request->session()->forget('form_input');

        // 完了画面表示
        return view('auth.register_complete');
    }

}
