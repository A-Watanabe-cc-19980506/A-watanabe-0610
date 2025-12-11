<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminCheck
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 1) {
            return redirect()->route('home.index'); // 一般トップへ戻す
        }

        return $next($request);
    }
}
