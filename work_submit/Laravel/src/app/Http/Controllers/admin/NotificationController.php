<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
  public function add()
    {
        return view('admin.notification.add');
    }

    public function addcomplete(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'text' => 'required|max:255',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
        ]);

        $notifications = new Notification();
        $notifications->title = $request["title"];
        $notifications->text = $request["text"];
        $notifications->start_at = $request["start_at"];
        $notifications->end_at = $request["end_at"];
        $notifications->save();

        $notifications = Notification::all();
        return view('admin.notification', compact('notifications'));
    }

    public function notification()
    {
        $notifications = Notification::all();
        return view('admin.notification', compact('notifications'));
    }

    public function detail($id)
    {
        $notifications = Notification::find($id);

        return view('admin.notification.detail', compact('notifications'));
    }

    public function update(Request $request, $id)
    {
        $notifications = Notification::find($id);

        $request->validate([
            'title' => 'required|max:255',
            'text' => 'required|max:255',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
        ]);

        $notifications->update([
            "title" => $request->title,
            "text" => $request->text,
            "start_at" => $request->start_at,
            "end_at" => $request->end_at
            
        ]);

        //return $request->end_at;

        return redirect()->route('admin.notification');
    }

    public function destroy($id)
    {
        $notifications = Notification::find($id);
        $notifications->destroy($id);

        return redirect()->route('admin.notification');
    }
}