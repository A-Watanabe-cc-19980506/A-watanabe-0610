<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // ログインしていて、かつ role が 1 ならOK
        if (Auth::check() && Auth::user()->role === 1) {
            return $next($request);
        }

        // それ以外のユーザーはトップページへリダイレクト
        return redirect('/');
    }
}
