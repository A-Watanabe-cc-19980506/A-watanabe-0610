<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginUserRequest;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // public function testFunction(){
    //     $name = '千葉真一';
    //     $age = 85;
    //     // // return view('testFolder/index');
    //     // // echo "私は{$name}です。生きていたら年齢は{$age}です！";
    //     // return view('testFolder/index',[$name, $age]);

    //     // return view('testFolder/index');
    //     // echo "私は{$name}です。生きていたら年齢は{$age}です！";
    //     return view('testFolder/index',['name' => $name, 'age' => $age]);
    // }

    // public function testFunction(Request $request)
    // {
    //     $name = "";
    //     $age = "";
    //     // // return view('testFolder/index');
    //     // // echo "私は{$name}です。生きていたら年齢は{$age}です！";
    //     // return view('testFolder/index',[$name, $age]);

    //     // return view('testFolder/index');
    //     // echo "私は{$name}です。生きていたら年齢は{$age}です！";
    //     if ($request->isMethod('POST')) {
    //         $name = '千葉真一';
    //         $age = 85;
    //         var_dump("POSTメソッドでリクエストした！！！");
           
    //     } else if ($request->isMethod('GET')) {
    //         $name = '加藤永吉';
    //         $age = 28;
    //         var_dump("GETメソッドでリクエストした！！！");
            
    //     }
    //     return view('testFolder/index', ['name' => $name, 'age' => $age]);
    //     // echo "{$name}です。{$age}です。";
    // }

    public function testFunction(Request $request)
    {
       
        // // return view('testFolder/index');
        // // echo "私は{$name}です。生きていたら年齢は{$age}です！";
        // return view('testFolder/index',[$name, $age]);

        // return view('testFolder/index');
        // echo "私は{$name}です。生きていたら年齢は{$age}です！";
        
        return view('testFolder/index');
        // echo "{$name}です。{$age}です。";
    }


    // //ログイン認証
    // public function authenticate(LoginUserRequest $request)
    // {
    //     $credentials = $request->validate([
    //         'email' => ['required', 'email'],
    //         'password' => ['required'],
    //     ]);

    //     if (Auth::attempt($credentials)) {
    //         dump('認証成功してます。');
    //         //認証されたユーザー
    //         $user = Auth::user();

    //         dump('AuthControllerの認証の中です');
    //         dump('$userです');
    //         dump($user);

    //         //session fixationを防ぐためにセッションを再生成
    //         // $request->session()->regenerate();

    //         // $request->session()->put('authuser', $user);
    //         // session(['authuser' => $user]);
    //         // session(['authuser' => Auth::check()]);

    //         $request->session()->reflash();

    //         // dump('sessionにauthuserとして認証済みユーザーを入れてみた値です');
    //         // dump(session('authuser'));
    //         // dump(session()->all());

    //         // return view('testFolder.admin_user', ['authuser' => $user]);
    //         return view('testFolder.admin_user');

    //         //以下はミドルウェアでフィルターしているので消してもＯＫ
    //         //と思ったが、ミドルウェアは行先を決めるというより、フィルターを
    //         //かけるという考えなので、ここでも分岐を記載するべきと判断
    //         //以下、なんとなくコメントアウト
    //         // if ($user['role'] == 1) {
    //         //     //adminユーザー
    //         //     // return view('testadminpage'); //無効　ルーティングで指定されたURLを参照
    //         //     // return view('admin/index', ['user' => $user]); //有効　ファイルパスを指定
    //         //     return view('testFolder.admin_user', ['authuser' => Auth::user()]);
    //         //     // return view('testFolder.admin_user');
    //         //     // return view('admin/index');
    //         // } else {
    //         //     //一般ユーザー
    //         //     // return redirect()->intended('top');
    //         //     // return view('/testnormaluserpage');
    //         //     return view('testFolder.normal_user'); //有効　ファイルパスを指定
    //         // }
    //     } else {
    //         dump('認証を失敗してます。');
    //         return back()
    //             ->withErrors([ //エラー内容記載
    //                 'auth_error' => '入力された情報に誤りがあります。',
    //             ])->withInput([ //入力データの付加※バリデーションエラーではないので、oldセッションから取得ではなくリダイレクトからpost値をoldインプットとして返すやり方
    //                 'email' => $request->email,
    //             ]);
    //     }
    // }

}
