<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;

class NotificationController extends Controller
{
    // お知らせ一覧
    public function index()
    {
        $notifications = News::where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->orderBy('start_date', 'desc')
            ->get();
        return view('notification.index', compact('notifications'));
    }

    // お知らせ詳細
    public function show($id)
    {
        $notification = News::findOrFail($id);
        return view('notification.show', compact('notification'));
    }
}
