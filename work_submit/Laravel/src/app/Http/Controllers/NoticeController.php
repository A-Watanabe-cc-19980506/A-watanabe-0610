<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;


class NoticeController extends Controller
{
  public function index()
  {
    // 本日
    $today=Carbon::today();

    // 表示期限内
    $notifications=Notification::where('start_at','<=',$today)
      ->where('end_at','>=',$today)
      ->orderBy('start_at','desc')
      ->get();

    // 戻る
    return view('home.notifications.index', compact('notifications'));
  }

  // 詳細
  public function show($id)
  {
    $notification = Notification::findOrFail($id);
    return view('home.notifications.show',compact('notification'));
  }
}
