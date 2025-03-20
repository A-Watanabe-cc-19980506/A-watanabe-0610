<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\RegistUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    //新規登録画面表示
    public function index(){
        return view('user.registration.index');
    }
    //新規登録・確認画面
    public function confirm(RegistUserRequest $request){

       
        //セッションにリクエストの中身を全て保存
        session()->put([
            'last_name_kana'   => $_POST['last_name_kana'],
            'first_name_kana'  => $_POST['first_name_kana'],
            'last_name_kanji'  => $_POST['last_name_kanji'],
            'first_name_kanji' => $_POST['first_name_kanji'],
            'email'            => $_POST['email'],
            'password'         => $_POST['password'],
        ]);
        //確認画面表示
        return view('user.registration.confirm');

    }
    //新規登録・完了画面
    public function completed(Request $request){

        //戻るボタンを押された時はリダイレクト
        if ($request->input('back') === 'back') {
            return redirect()->route('registration.index')->withInput();
        }
       // セッション中の全データを取得する
        $user_data = $request->session()->all();
       //データベースに追加する
        DB::table('users')->insert([
            'last_name_kana'   => $user_data['last_name_kana'],
            'first_name_kana'  => $user_data['first_name_kana'],
            'last_name_kanji'  => $user_data['last_name_kanji'],
            'first_name_kanji' => $user_data['first_name_kanji'],
            'email'            => $user_data['email'],
            'password'         => Hash::make($user_data['password']),
            'role'             => 0,
        ]);
        //完了画面表示    
        return view('user.registration.completed');

    
  }
}
