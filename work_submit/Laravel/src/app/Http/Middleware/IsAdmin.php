<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class IsAdmin
{
  public function handle(Request $request, Closure $next)
  {
    $user = $request->user();
    if ($user && (defined('App\Models\User::ROLE_ADMIN') ? $user->role === \App\Models\User::ROLE_ADMIN : (int)$user->role === 1)) {
      return $next($request);
    }
    return redirect()->route('dashboard')->with('error', '権限がありません。');
  }
}
