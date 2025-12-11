<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        //ログインページへ
        if (!Auth::check()) {
            return redirect()->route('home.index');
        }

        //ホームへ
        if (Auth::user()->role !== 1) {
            return redirect()->route('home.index');
        }

        return $next($request);
    }
}
