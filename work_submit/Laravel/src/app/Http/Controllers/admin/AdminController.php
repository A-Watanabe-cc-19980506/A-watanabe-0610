<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(){
            // 管理者であれば、adminへアクセス
            if( Auth::check() ) {
                $user = Auth::user();
                $role = $user->role;
                if( $role == User::ADMIN ) {
                    return view('admin.index');
                }
            }
            // 管理者以外は、ログイン状況によらず、ユーザーページへリダイレクト
            return redirect('/');
    }
}
