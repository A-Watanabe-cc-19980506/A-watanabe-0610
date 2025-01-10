<?php

namespace App\Http\Controllers\admin\notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\RegistNotificationRequest;
use App\Models\Notification;

class NotificationDetailController extends Controller
{
    public function detailView($id)
    {
        $notifications = Notification::find($id)->toArray();
        return view('admin.notification.detail', compact('notifications'));
    }

    public function update(RegistNotificationRequest $request, $id)
    {
        $notification = Notification::find($id);
        $notification->update($request->all());
        return redirect()->route('admin.notification.list');
    }
}
