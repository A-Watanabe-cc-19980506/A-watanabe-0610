<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Services\RegistrationService;

class RegisterController extends Controller
{
    public function showForm(Request $request){
        return view('auth.register');
    }

    public function confirm(RegisterRequest $request){
        $validated = $request->validated();
        session(['register_data' => $validated]);
        return view('auth.register_confirm', ['data' => $validated]);
    }

    public function complete(Request $request, RegistrationService $service){
        $data = session('register_data');
        if (!$data) {
            return redirect()->route('register.form')->with('error', '登録情報が見つかりません。');
        }
        $service->register($data);
        session()->forget('register_data');
        return view('auth.register_complete');
    }

    public function back(Request $request){
        return redirect()->route('register.form')->withInput($request->except('password'));
    }
}
