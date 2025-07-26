<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class AdminMiddleware
{
    public function handle($request, Closure $next){
        if (Auth::check() && Auth::user()->role === User::ROLE_ADMIN) {
            return $next($request);
        }
         return redirect()->route('user.dashboard');
    }
}
