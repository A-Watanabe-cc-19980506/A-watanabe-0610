<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        //ログインページへ
        if (!Auth::check()) {
            return redirect()->route('home.index');
        }

        //ホームへ
        if (Auth::user()->role !== User::ROLE_ADMIN) {
            return redirect()->route('home.index');
        }

        return $next($request);
    }
}
