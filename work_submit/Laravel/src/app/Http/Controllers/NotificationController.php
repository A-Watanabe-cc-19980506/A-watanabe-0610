<?php

namespace App\Http\Controllers;

use App\Models\Notification;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;

class NotificationController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function index()
    {
        //"開始日 <= 今日 <= 終了日"のお知らせを取得
        $notifications = Notification::where('start_at', '<', now())->where('end_at', '>', now())->get();
        return view('notification.index', ['notifications' => $notifications]);
    }

    public function detail(Notification $notification)
    {
        //対象IDのクラスをviewに引き渡し
        return view('notification.detail', ['notification' => $notification]);
    }
}
