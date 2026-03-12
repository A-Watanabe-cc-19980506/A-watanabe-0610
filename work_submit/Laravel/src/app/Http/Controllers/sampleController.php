<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Sample;

class SampleController extends Controller
{
    // 直接入れない
    public function __construct()
    {
        $this->middleware('auth')->only(['index']);
    }

    // ログイン画面表示
    public function getAuth()
    {
        return view('auth', ['message' => 'ユーザー認証']);
    }

    // ログイン処理
    public function postAuth(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        if (Auth::attempt(['email' => $email, 'password' => $password])) {

            //  成功したら sample へ移動
            return redirect('/sample');

        } else {

            //  失敗したらログイン画面へ戻す
            return view('auth', ['message' => 'ログインに失敗しました']);
        }
    }

    // sample.blade.php を表示
    public function index()
    {
        $samples = DB::select('select * from samples');
        return view('sample', compact('samples'));
    }

    // 登録
    public function store(Request $request)
    {
        DB::insert(
            'insert into samples (column1, column2, column3) values (?, ?, ?)',
            [
                $request->column1,
                $request->column2,
                $request->column3
            ]
        );

        return redirect('/sample');
    }

    // 更新
    public function update(Request $request, $id)
    {
        DB::update(
            'update samples set column1 = ?, column2 = ?, column3 = ? where id = ?',
            [
                $request->column1,
                $request->column2,
                $request->column3,
                $id
            ]
        );

        return redirect('/sample');
    }

    // 削除
    public function delete($id)
    {
        DB::delete('delete from samples where id = ?', [$id]);
        return redirect('/sample');
    }
}

