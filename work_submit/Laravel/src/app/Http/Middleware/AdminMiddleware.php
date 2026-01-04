<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('user.dashboard');
        }
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('user.dashboard');
        }
        return $next($request);
    }
}
