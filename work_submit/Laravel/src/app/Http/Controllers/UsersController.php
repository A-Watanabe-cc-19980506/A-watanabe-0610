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
            if ($user->role == \App\Models\User::ROLE_ADMIN) {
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
        $products = Product::all();

        $favorites = [];
        if (Auth::check()) {
            $favorites = Favorite::where('user_id', Auth::id())->pluck('product_id')->toArray();
        }

        $favoritesUser = Favorite::all()->pluck('user_id')->toArray();

        $categories = Category::all()->pluck('id')->toArray();

        return view('admin.user', ['products' => $products, 'favorites' => $favorites, 'favoritesUser' => $favoritesUser,'categories' => $categories]);

    }

    public function productDetail($id)
    {
        $products = Product::findOrFail($id);

        $favorited = false;
        if (Auth::check()) {
            $favorited = Favorite::where('user_id', Auth::id())->where('product_id', $products->id)->exists();
        }
        return view('admin.product_detail', ['products' => $products, 'favorited' => $favorited]);
    }

    public function user()
    {
        $products = Product::all();

        $favorites = [];
        if (Auth::check()) {
            $favorites = Favorite::where('user_id', Auth::id())->pluck('product_id')->toArray();
        }

        $favoritesUser = Favorite::all()->pluck('user_id')->toArray();

        $categories = Category::all()->pluck('id')->toArray();

        return view('admin.user', ['products' => $products, 'favorites' => $favorites, 'favoritesUser' => $favoritesUser, 'categories' => $categories]);
    }

    public function adminUser()
    {
        $products = Product::all();

        $favorites = [];
        if (Auth::check()) {
            $favorites = Favorite::where('user_id', Auth::id())->pluck('product_id')->toArray();
        }

        $favoritesUser = Favorite::all()->pluck('user_id')->toArray();

        $categories = Category::all()->pluck('id')->toArray();

        return view('admin.user', ['products' => $products, 'favorites' => $favorites, 'favoritesUser' => $favoritesUser, 'categories' => $categories]);
    }

    public function news()
    {
        $today = Carbon::today();
        $notifications = Notification::whereDate('start_at', '<=', $today)->whereDate('end_at', '>=', $today)->get();
        return view('admin/news/news', ['notifications' => $notifications]);
    }

    public function newsContent($id)
    {
        $notifications = Notification::find($id);
        return view('admin.news.content', ['notifications' => $notifications]);
    }
}