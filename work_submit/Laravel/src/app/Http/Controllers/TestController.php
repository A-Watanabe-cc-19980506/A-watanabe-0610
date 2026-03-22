<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\test;

class TestController extends Controller
{
    public function input()
    {
        $tests  = test::get();
        return view('test', compact('tests'));
    }
}
