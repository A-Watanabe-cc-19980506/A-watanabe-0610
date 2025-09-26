<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class UserNotificationController extends Controller
{
    public function list()
{
    $today = Carbon::today()->toDateString();

    $notifications = Notification::where('start_at', '<=', $today)
        ->where(function ($query) use ($today) {
            $query->where('end_at', '>=', $today)
                  ->orWhereNull('end_at');
        })
        ->get();

    return view('user.notice.list', compact('notifications'));
}

    public function details($id)
    {
        $notifications = Notification::find($id);
        return view('user.notice.details', compact('notifications'));
    }
}
