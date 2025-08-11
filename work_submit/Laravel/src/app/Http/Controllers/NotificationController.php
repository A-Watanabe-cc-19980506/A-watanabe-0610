<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
public function list()
{
  $notifications = Notification::active()->get();
  return view('notification.list', compact('notifications'));
}
public function show($id)
{
  $notification = Notification::findOrFail($id);
    return view('notification.detail', compact('notification'));
}
}