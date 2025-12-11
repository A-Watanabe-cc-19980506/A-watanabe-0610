<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SampleController extends Controller
{
    public function example(Request $request)
    {
        if ($request->isMethod('get')) {
            $title = "GETでアクセスしました";
            $message = "これはGETのメッセージです。";

            return view('sample', [
                'title' => $title,
                'message' => $message,
            ]);
        }

        if ($request->isMethod('post')) {
            $title = "POSTでアクセスしました";
            $message = "これはPOSTのメッセージです。";

            return view('sample', [
                'title' => $title,
                'message' => $message,
            ]);
        }
    }
}
