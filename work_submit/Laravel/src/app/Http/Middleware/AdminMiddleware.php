<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // ログインしていない場合
        if (!Auth::check()) {
            return redirect()->route('login.form');
        }

        // role が 1 じゃない場合（管理者じゃない）
        if (Auth::user()->role != 1) {
            abort(403, '管理者のみアクセス可能です');
        }

        return $next($request);
    }
}