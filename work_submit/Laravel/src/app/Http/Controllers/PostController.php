<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\Validation;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Session;

class PostController extends Controller
{
    public function post(Validation $request)
    {
        $seiKana = $request->input('sei_kana');
        $meiKana = $request->input('mei_kana');
        $seiKanji = $request->input('sei_kanji');
        $meiKanji = $request->input('mei_kanji');
        $email = $request->input('email');
        $password = $request->input('password');

        $request->session()->put([
            'seiKana' => $request->input('sei_kana'),
            'meiKana' => $request->input('mei_kana'),
            'seiKanji' => $request->input('sei_kanji'),
            'meiKanji' => $request->input('mei_kanji'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ]);

        return view('admin/confirm')->with([
            "sei_kana" => $seiKana,
            "mei_kana" => $meiKana,
            "sei_kanji" => $seiKanji,
            "mei_kanji" => $meiKanji,
            "email" => $email,
            "password" => $password
        ]);

    }
    public function create(Request $request)
    {
        if ($request->input('back') == 'back') {
            return redirect('/regist')
                ->withInput([
                    'sei_kana' => $request->session()->get('seiKana'),
                    'mei_kana' => $request->session()->get('meiKana'),
                    'sei_kanji' => $request->session()->get('seiKanji'),
                    'mei_kanji' => $request->session()->get('meiKanji'),
                    'email' => $request->session()->get('email'),
                ]);
        }
        $param = [
            'seiKana' => $request->session()->get('seiKana'),
            'meiKana' => $request->session()->get('meiKana'),
            'seiKanji' => $request->session()->get('seiKanji'),
            'meiKanji' => $request->session()->get('meiKanji'),
            'email' => $request->session()->get('email'),
            'password' => Hash::make($request->session()->get('password')),
        ];
        DB::insert(
            'insert into users 
            (last_name_kana, first_name_kana, last_name_kanji, first_name_kanji, email, password, role) 
            values
            (:seiKana, :meiKana, :seiKanji, :meiKanji, :email, :password, 0)',
            $param
        );
        return view('admin/complete');
    }
}