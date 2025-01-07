<?php

namespace App\Http\Controllers\admin\notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationListController extends Controller
{
    public function listView()
    {
        $notifications = Notification::all()->toArray();
        return view('admin.notification.list', compact('notifications'));
    }

    public function listDelete($id)
    {
        Notification::find($id)->delete();
        return redirect()->route('admin.notification.list');
    }
}
