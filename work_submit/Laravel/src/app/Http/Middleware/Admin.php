<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class Admin
{
    public function handle(Request $request, Closure $next)
    {
        // 未ログイン or 管理者でない場合
        if (
            !auth()->check() ||
            auth()->user()->role !== User::ROLE_ADMIN
        ) {
            return redirect()->route('user.index');
        }

        return $next($request);
    }
}