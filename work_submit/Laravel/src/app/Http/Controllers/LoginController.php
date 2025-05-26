<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Requests\RegistProductRequest;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view("login");
    }

    public function login(RegistProductRequest $request)
    {
        $validated = $request->validated();
        if (Auth::attempt($validated)) {
            $request->session()->regenerate();
            $value = DB::table('users')->where('email', $request->email)->value('role');
            if ($value == 1) {
                return redirect('admin/index');
            } else {
                return redirect('top');
            }
        }
        return back()->withErrors([
            'login_error' => '入力された情報に誤りがあります。',
        ])->withInput();
    }

    public function logout(RegistProductRequest $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/top');
    }

}