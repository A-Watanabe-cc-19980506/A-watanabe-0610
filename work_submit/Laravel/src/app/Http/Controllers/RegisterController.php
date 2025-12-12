<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterConfirmRequest;
use App\Http\Requests\RegisterStoreRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('register.register');
    }

    public function confirm(RegisterConfirmRequest $request)
    {
        return view('register.confirm', [
            'displayData' => $request->validated()
        ]);
    }


    //登録処理
    public function store(RegisterStoreRequest $request)
    {
        $data = $request->validated();

        User::create($data);

        $data['password'] = Hash::make($data['password']);

        $data['role'] = 0;

        User::create($data);

        return view('register.complete');
    }
}
