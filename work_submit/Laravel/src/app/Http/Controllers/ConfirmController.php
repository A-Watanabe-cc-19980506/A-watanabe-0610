<?php
use App\Http\Requests\RegisterRequest;

public function showRegister()
{
    return view('auth.register');
}

public function confirm(RegisterRequest $request)
{
    $data = $request->all();

    return view('auth.confirm',compact('data'));
}
?>