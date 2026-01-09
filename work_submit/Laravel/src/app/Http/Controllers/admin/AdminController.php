<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        // 未ログインは auth middleware で弾かれる
        if (auth()->check() && auth()->user()->role !== 1) {
            abort(403);
        }
    }

    public function index()
    {
        return view('admin.index');
    }
}

