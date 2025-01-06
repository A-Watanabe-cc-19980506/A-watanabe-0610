<?php

namespace App\Http\Controllers\admin\notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationListController extends Controller
{
    public function listView()
    {
        return view('admin.notification.list');
    }
}
