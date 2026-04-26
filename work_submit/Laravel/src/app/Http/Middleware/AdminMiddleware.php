<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        // 未ログイン
        if (!auth()->check()) {
            return redirect('/');
        }

        // 管理者じゃない
        if (auth()->user()->role != 1) {
            return redirect('/');
        }

        return $next($request);
    }
}