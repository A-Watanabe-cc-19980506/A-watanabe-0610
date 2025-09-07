<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate-Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // もしログインしていない、または、ログインしているユーザーのroleが1（管理者）でなければ、
        if (!auth()->check() || auth()->user()->role !== 1) {
            // ユーザー画面トップ（/）にリダイレクトする
            return redirect('/');
        }

        // 管理者であれば、そのままリクエストを続行する
        return $next($request);
    }
}
