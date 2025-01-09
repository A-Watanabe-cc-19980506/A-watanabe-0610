<?php

namespace App\Http\Controllers\admin\notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationDetailController extends Controller
{
    public function detailView($id)
    {
        $notifications = Notification::find($id)->toArray();
        return view('admin.notification.detail', compact('notifications'));
    }
}
