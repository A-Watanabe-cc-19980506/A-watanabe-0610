<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\Validation;

use App\Models\Product;
use App\Models\Favorite;
use App\Models\Notification;
use App\Models\Category;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Validator;

use Carbon\Carbon;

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
        $product = Product::all();

        $favorite = [];
        if (Auth::check()) {
            $data2 = Favorite::where('user_id', Auth::id())->pluck('product_id')->toArray();
        }

        $category = Category::all()->pluck('id')->toArray();

        return view('admin.user', ['product' => $product, 'favorite' => $favorite, 'category' => $category]);

    }

    public function productDetail($id)
    {
        $product = Product::findOrFail($id);

        $favorited = false;
        if (Auth::check()) {
            $favorited = Favorite::where('user_id', Auth::id())->where('product_id', $product->id)->exists();
        }
        return view('admin.product_detail', ['product' => $product, 'favorited' => $favorited]);
    }

    public function user()
    {
        $product = Product::all();

        $favorite = [];
        if (Auth::check()) {
            $data2 = Favorite::where('user_id', Auth::id())->pluck('product_id')->toArray();
        }

        $category = Category::all()->pluck('id')->toArray();

        return view('admin.user', ['product' => $product, 'favorite' => $favorite, 'category' => $category]);
    }

    public function adminUser()
    {
        $product = Product::all();

        $favorite = [];
        if (Auth::check()) {
            $data2 = Favorite::where('user_id', Auth::id())->pluck('product_id')->toArray();
        }

        $category = Category::all()->pluck('id')->toArray();

        return view('admin.user', ['product' => $product, 'favorite' => $favorite, 'category' => $category]);
    }

    public function news()
    {
        $today = Carbon::today();
        $notification = Notification::whereDate('start_at', '<=', $today)->whereDate('end_at', '>=', $today)->get();
        return view('admin/news/news', ['notification' => $notification]);
    }

    public function newsContent($id)
    {
        $notification = Notification::find($id);
        return view('admin.news.content', ['notification' => $notification]);
    }
}