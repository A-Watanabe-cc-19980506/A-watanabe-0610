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
        $sei_kana = $request->input('sei_kana');
        $mei_kana = $request->input('mei_kana');
        $sei_kanji = $request->input('sei_kanji');
        $mei_kanji = $request->input('mei_kanji');
        $email = $request->input('email');
        $password = $request->input('password');

        $request->session()->put([
            'sei_kana' => $request->input('sei_kana'),
            'mei_kana' => $request->input('mei_kana'),
            'sei_kanji' => $request->input('sei_kanji'),
            'mei_kanji' => $request->input('mei_kanji'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ]);

        return view('admin/confirm')->with([
            "sei_kana" => $sei_kana,
            "mei_kana" => $mei_kana,
            "sei_kanji" => $sei_kanji,
            "mei_kanji" => $mei_kanji,
            "email" => $email,
            "password" => $password
        ]);

    }
    public function create(Request $request)
    {
        if ($request->input('back') == 'back') {
            return redirect('/regist')
                ->withInput([
                    'sei_kana' => $request->session()->get('sei_kana'),
                    'mei_kana' => $request->session()->get('mei_kana'),
                    'sei_kanji' => $request->session()->get('sei_kanji'),
                    'mei_kanji' => $request->session()->get('mei_kanji'),
                    'email' => $request->session()->get('email'),
                ]);
        }
        $param = [
            'sei_kana' => $request->session()->get('sei_kana'),
            'mei_kana' => $request->session()->get('mei_kana'),
            'sei_kanji' => $request->session()->get('sei_kanji'),
            'mei_kanji' => $request->session()->get('mei_kanji'),
            'email' => $request->session()->get('email'),
            'password' => Hash::make($request->session()->get('password')),
        ];
        DB::insert(
            'insert into users 
            (last_name_kana, first_name_kana, last_name_kanji, first_name_kanji, email, password, role) 
            values
            (:sei_kana, :mei_kana, :sei_kanji, :mei_kanji, :email, :password, 0)',
            $param
        );
        return view('admin/complete');
    }
}