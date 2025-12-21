<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterConfirmRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        $data = session('register_data', []);

        return view('register.register', [
            'data' => $data
        ]);
    }

    public function confirm(RegisterConfirmRequest $request)
    {
        $data = $request->validated();

        session(['register_data' => $data]);

        return view('register.confirm', [
            'displayData' => $data
        ]);
    }


    //登録処理
    public function store()
    {
        $data = session('register_data');

        if (!$data) {
            return redirect()->route('register.index');
        }

        $data['password'] = Hash::make($data['password']);

        $data['role'] = User::ROLE_USER;

        User::create($data);

        session()->forget('register_data');

        return view('register.complete');
    }
}
