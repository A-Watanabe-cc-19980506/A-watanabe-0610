<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\Validation;

use App\Models\Product;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Validator;

class UsersController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('user_logout');
        }
        return view('admin.login');
    }
    public function login(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        $validator = Validator::make(
            $request->all(),
            ["email" => ["required", "email"], "password" => ["required"]],
            [
                'email.required' => 'メールアドレスは必ず入力してください。',
                'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
                'password.required' => 'パスワードは必ず入力してください。'
            ]
        );
        if ($validator->fails()) {
            return redirect('/login')->withErrors($validator);
        }

        if (Auth::attempt(['email' => $email, 'password' => $password])) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->role === 1) {
                return redirect()->route('admin.index');
            } else {
                return redirect()->route('user');
            }
        }

        return back()->withErrors([
            'login_error' => '入力された情報に誤りがあります。'
        ]);
    }


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function top()
    {
        DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->get();
        $data = Product::all();
        return view('admin/no_user', ['data' => $data]);
    }

    public function productDetail($id)
    {
        DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->get();
        $data = Product::find($id);
        return view('admin.product_detail', ['data' => $data]);
    }

    public function user()
    {
        DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->get();
        $data = Product::all();
        return view('admin/user', ['data' => $data]);
    }
    public function uProductDetail($id)
    {
        DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->get();
        $data = Product::find($id);
        return view('admin.u_product_detail', ['data' => $data]);
    }

    public function adminUser()
    {
        DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->get();
        $data = Product::all();
        return view('admin.admin_user', ['data' => $data]);
    }
}