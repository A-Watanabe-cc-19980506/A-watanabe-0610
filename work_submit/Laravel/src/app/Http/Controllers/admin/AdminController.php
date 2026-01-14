<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;


class AdminController extends Controller
{
    public function __construct()
    {
        // 未ログインは auth middleware で弾かれる
        if (auth()->check() && auth()->user()->role !== User::ADMIN) {
            abort(403);
        }
    }

    public function index()
    {
        return view('admin.index');
    }
}

