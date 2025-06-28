<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::0()->role === '1') {
            return $next($request);
        }

        return redirect('/top'); // 管理者以外はトップへリダイレクト
    }
}