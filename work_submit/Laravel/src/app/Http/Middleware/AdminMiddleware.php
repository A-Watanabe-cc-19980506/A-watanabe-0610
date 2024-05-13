<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // ユーザーがログインしており、かつ管理ユーザーである場合
        if (Auth::check() && Auth::user()->role === 1) {
            // リクエストを処理します
            return $next($request);
        } else {
            // ログインしていないか、管理ユーザーでない場合はトップにリダイレクトします
            return redirect()->route('user.top');
        }
    }
}