<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * 管理者であるかを確認するリクエストハンドラ。
     *
     * ログイン中のユーザーのroleを検証し、
     * 管理者でない場合は、一般ユーザーのトップページへリダイレクトする。
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 未ログインまたは管理者でない場合
        if (!Auth::check() || Auth::user()->role != User::ROLE_ADMIN) {
            // 一般ユーザーのトップページにリダイレクト
            return redirect()->route('user.index');
        }

        // 通過した場合、リクエストを進める
        return $next($request);
    }
}
