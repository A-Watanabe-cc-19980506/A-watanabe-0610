<?php
use App\Http\Requests\RegisterRequest;

public function showRegister()
{
    return view('register');
}

public function confirm(RegisterRequest $request)
{
    $data = $request->all();

    return view('confirm',compact('data'));
}
?>