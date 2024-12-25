<?php

namespace App\Http\Controllers\top;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Carbon;

class NotificationController extends Controller
{
  public function showNotificationIndex()
  {
    $now = Carbon::now()->format('Y/m/d');
    $notifications = Notification::where('start_at', '<=', $now)->where('end_at', '>=', $now)->orderByDesc('start_at')->orderBy('id')->get();

    return view('laravel.notification.list', ['notifications' => $notifications]);
  }


  public function showNotificationDetail($notification_id)
  {
    $notification = Notification::find($notification_id);

    return view('laravel.notification.detail', ['notification' => $notification]);
  }
}
