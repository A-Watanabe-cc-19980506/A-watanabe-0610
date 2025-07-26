<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function create()
{
    return view('admin.notification.create');
}

public function index()
{
    return view('admin.notification.index');
}
}
