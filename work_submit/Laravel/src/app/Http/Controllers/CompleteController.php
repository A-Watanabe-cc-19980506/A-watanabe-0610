<?php
namespace App\Http\Controllers;
class CompleteController extends Controller
{
    public function showCompleteForm()
    {
        session()->forget('user_data');
        return view("complete");
    }
}