<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class MypageController extends Controller
{
    public function mypage()
    {
        // ログインユーザーの情報を取得
        $user = Auth::user();
        return view('mypage', ['user' => $user]);
    }
}