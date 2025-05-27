<?php
namespace App\Http\Controllers;
use App\Http\Requests\RegistProductRequest;
class TopController extends Controller
{
    public function showTopForm(RegistProductRequest $request)
    {
        return view("top");
    }
}