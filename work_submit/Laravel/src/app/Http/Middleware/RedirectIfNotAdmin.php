<?php
// app/Http/Middleware/RedirectIfNotAdmin.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfNotAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ログインしてない
        if (!Auth::check()) {
            return redirect('/');
        }

        // ログインしてるけど、管理者じゃない（roleが1じゃない）
        if (Auth::user()->role !== 1) {
            return redirect('/');
        }

        return $next($request);
    }
}