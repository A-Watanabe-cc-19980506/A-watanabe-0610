<?php
namespace App\Http\Controllers\hand_on;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SampleController extends Controller
{
    public function show()
    {
        $title = "Laravelの学習";
        $message = "Bladeテンプレートを使って変数を表示する方法";

        return view('hand_on.sample', compact('title', 'message'));
    }
}