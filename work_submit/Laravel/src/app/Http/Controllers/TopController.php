<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TopController extends Controller
{
  public function top()
  {
     $user = Auth::user();

        if ($user && $user->role === \App\Models\User::ROLE_ADMIN) {
            return view('top'); // 管理者用のトップページ
        }
    return view('top');
  }
}