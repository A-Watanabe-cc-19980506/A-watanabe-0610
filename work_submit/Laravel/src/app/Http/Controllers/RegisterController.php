<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\RegistProductRequest;

class RegisterController extends Controller{

    public function showRegisterForm(){
        return view('form');
    }
    public function showRegisterComplete(){
        return view('complete');
    }
    public function confirm(RegistProductRequest $request){
        $request->session()->put('form_data', $request->all());
        // 確認画面に遷移
        return view('confirm', ['inputs' => $request->all()]);
    }

    // DBに登録処理を実行
    public function db_complete(Request $request){

        $registerData = $request->session()->get('form_data');

        if (!$registerData) {

            return redirect()->route('register.form')->with('error_message', '登録情報が見つかりません。'); // error_message をビューで表示する準備が必要
        }

        try {

            $user = User::create([
                'last_name_kana' => $registerData['last_name_kana'],
                'first_name_kana' => $registerData['first_name_kana'],
                'last_name_kanji' => $registerData['last_name'],
                'first_name_kanji' => $registerData['first_name'],
                'email' => $registerData['email'],
                'password' => Hash::make($registerData['password']), 
                'role' => '0',
            ]);

            Auth()->login($user); // 登録後に自動でログイン

            // 登録後、セッションデータを削除
            $request->session()->forget('form_data');

            // 登録完了にリダイレクト
            return redirect()->route('register.complete')->with('success_message', '登録が完了しました。');

        } catch (\Illuminate\Database\QueryException $e) { 
            return redirect()->route('register.form')->withErrors(['error' => 'データベースへの登録中にエラーが発生しました。']);
        } catch (\Exception $e) {
            return redirect()->route('register.form')->withErrors(['error' => '登録中に予期せぬエラーが発生しました。']);
        }
    }
}

