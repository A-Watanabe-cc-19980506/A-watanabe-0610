<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class userController extends Controller
{
    public function user()
    {
        return view('admin.top');
    }

    public function adminTop()
    {
        return view('admin');
    }
}
