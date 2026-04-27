<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Requests\NotificationRequest;


class NotificationController extends Controller
{
    public function create()
    {
        return view('admin.notifications.create');
    }

    public function store(NotificationRequest $request)
    {
        $data = $request->validated();

        Notification::create($data);
        
        return redirect()->route('admin.notifications.index');
    }

    public function adminIndex()
    {
        $notifications = Notification::all();

        return view('admin.notifications.index', compact('notifications'));
    }

    public function edit(Notification $notification)
    {
        return view('admin.notifications.edit', compact('notification'));
    }

    public function update(NotificationRequest $request, Notification $notification)
    {
        $data = $request->validated();

        $notification->title = $data['title'];
        $notification->text = $data['text'];
        $notification->start_at = $data['start_at'];
        $notification->end_at = $data['end_at'];

        $notification->save();

        return redirect()->route('admin.notifications.index');
    }
    
    public function destroy(Notification $notification)
    {
        $notification->delete();

        return redirect()->route('admin.notifications.index');
    }

    public function index()
    {
        $now = now();

        $notifications = Notification::where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->get();

        return view('notification.index', compact('notifications'));
    }

    public function show(Notification $notification)
    {
        return view('notification.show', compact('notification'));
    }

}

