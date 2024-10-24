<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistNotificationRequest;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function create(){
        return view('admin.notification.create');
    }
    public function store(RegistNotificationRequest $request){
        $notification = new Notification;

        $notification->title = $request->input('title');
        $notification->text = $request->input('text');
        $notification->start_at = $request->input('start_at');
        $notification->end_at = $request->input('end_at');

        $notification->save();
        
        return redirect()->route('admin.notification.list');
    }
    public function list(){
        $notification_list = Notification::orderBy('start_at','desc')->get();

        return view('admin.notification.list',compact('notification_list'));
    }
    public function detail($id){
        $notification = Notification::find($id);

        return view('admin.notification.detail',compact('notification'));
    }
    public function update(RegistNotificationRequest $request,$id){
        $notification = Notification::find($id);

        $notification->title = $request->input('title');
        $notification->text = $request->input('text');
        $notification->start_at = $request->input('start_at');
        $notification->end_at = $request->input('end_at');

        $notification->save();

        return redirect()->route('admin.notification.list');
    }
    public function delete($id){
        $notification = Notification::find($id);

        $notification->delete();
    
        return redirect()->route('admin.notification.list');
    }
}