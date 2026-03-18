<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check()) {
                return redirect()->route('login.form');
            }

            /** @var User $user */
            $user = auth()->user();

            if (!$user->isAdmin()) {
                return redirect()->route('top');
            }

            return $next($request);
        });
    }

    public function index()
    {
        return view('admin.index');
    }
}
