<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * 一般ユーザーのトップページを表示する。
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        return view('user.index');
    }
}
