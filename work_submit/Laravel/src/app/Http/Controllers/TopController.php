<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\CheckRequest;
use App\Models\user;

class TopController extends Controller
{
    public function top()
    {
        return view('top.top_form');    
    }
}