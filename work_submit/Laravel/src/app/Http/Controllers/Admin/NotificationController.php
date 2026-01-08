<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('admin.notifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'text'     => 'required|string|max:255',
            'start_at' => 'required|date',
            'end_at'   => 'required|date|after_or_equal:start_at',
        ]);

        Notification::create($validated);

        return redirect()->route('admin.notifications.index');
    }

    public function show(Notification $notification)
    {
        return view('admin.notifications.show', compact('notification'));
    }
    public function update(Request $request, Notification $notification)
    {
        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'text'     => 'required|string|max:255',
            'start_at' => 'required|date',
            'end_at'   => 'required|date|after_or_equal:start_at',
        ]);

        $notification->update($validated);

        return redirect()->route('admin.notifications.index');
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('admin.notifications.index');
    }
}

