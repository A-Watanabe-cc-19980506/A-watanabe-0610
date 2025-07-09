<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
  public function notification_add(){
    return view('admin.notification.add');
  }

  public function notification(){
    return view('admin.notification.notification');
  }

}
