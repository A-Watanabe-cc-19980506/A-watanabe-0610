<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAdminUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {

        // middlewareは各ルートの最後に通す
        $response = $next($request);

        $user = Auth::user();

        if ($user == NULL) {
            //ログインしていない場合とセッションが切れた場合
            return redirect()->intended('/top');

        } elseif ($user['role'] == 0) {
            //一般ユーザーの場合
            return redirect()->intended('/top');

        } else{
            //管理者ユーザーの場合
        }

        return $response;
    }
}
