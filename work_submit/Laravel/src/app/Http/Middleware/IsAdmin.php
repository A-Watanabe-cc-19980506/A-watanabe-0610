<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
  public function handle(Request $request, Closure $next)
  {
    if (!auth()->check() || auth()->user()->role !== User::ROLE_ADMIN) {
      return redirect('/');
    }
    return $next($request);
  }
}