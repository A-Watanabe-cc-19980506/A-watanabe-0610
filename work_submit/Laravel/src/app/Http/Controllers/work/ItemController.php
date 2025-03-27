<?php

namespace App\Http\Controllers\work;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;



class ItemController extends Controller
{
    public function index(Request $request){
        if($request->isMethod('get')){
            return view('work.index');
        }
    }


}
