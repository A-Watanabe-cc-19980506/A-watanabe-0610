<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;

class UserNotificationController extends Controller
{
    // お知らせ一覧画面
    public function list()
    {
        $notifications = Notification::where('start_at', '<=', now())->where('end_at', '>=', now())->get();

        if($notifications->isEmpty()){
            $notifications = [];
        }

        return view('user/notification/list',compact('notifications'));
    }

    // お知らせ詳細画面
    public function detail($id) 
    {
        $notification = Notification::find($id);

        return view('user/notification/detail', compact('notification'));
    }
}
