<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class AdminMiddleware
{
    public function handle($request, Closure $next){
    if (!Auth::check()) {
        return redirect()->route('user.dashboard');
    }
    if (Auth::user()->role !== User::ROLE_ADMIN){
        return redirect()->route('user.dashboard');
    }
    return $next($request);
    }
}
