<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(Request $request){
        if($request->isMethod('get')){
            $var = 'get';
        }else{
            $var = 'post';
        }
        return view('index',compact('var'));
    }
}
