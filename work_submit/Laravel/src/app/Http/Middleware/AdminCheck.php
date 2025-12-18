<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AdminCheck
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== User::ROLE_ADMIN) {
            return redirect()->route('home.index');
        }

        return $next($request);
    }
}
