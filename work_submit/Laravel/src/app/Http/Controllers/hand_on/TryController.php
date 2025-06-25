<?php

namespace App\Http\Controllers\hand_on;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TryController extends Controller
{
    public function handleRequest(Request $request)
    {
        $data = [];

        if ($request->isMethod('get')) {
            $data['message'] = 'これは GET リクエストのデータです';
            $data['value'] = 'A';
        } elseif ($request->isMethod('post')) {
            $data['message'] = 'これは POST リクエストのデータです';
            $data['value'] = 'B';
        }

        return view('hand_on.try', $data);
    }
}