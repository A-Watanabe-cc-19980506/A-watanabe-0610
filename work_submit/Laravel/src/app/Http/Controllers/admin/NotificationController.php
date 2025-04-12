<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Requests\NotificationRequest;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class NotificationController extends Controller
{
    public function add(){

        $user = Auth::user();
        if(!$user || $user->role !== 1){
            return redirect()->route('work.index');
        }
        
        return view('admin.notification.add');
    }

    public function create(NotificationRequest $request){
        session([
            'title' => $request -> input('title'),
            'text' => $request -> input('text'),
            'start_at' => $request -> input('start_at'),
            'end_at' => $request -> input('end_at'),
        ]);
        Notification::create([
            'title' => session('title'),
            'text' => session('text'),
            'start_at' => session('start_at'),
            'end_at' => session('end_at'),
        ]);
        session()->forget([
            'title',
            'text',
            'start_at',
            'end_at',
        ]);

        return redirect() -> route('admin.notification.index');
    }

    public function index(){

        $user = Auth::user();
        if(!$user || $user->role !== 1){
            return redirect()->route('work.index');
        }

        $notifications = Notification::all();
        return view('admin.notification.index', compact('notifications'));
    }

    public function detail($id){

        $user = Auth::user();
        if(!$user || $user->role !== 1){
            return redirect()->route('work.index');
        }
        
        $notification = Notification::findOrFail($id);
        return view('admin.notification.detail', compact('notification'));
    }
    
    public function update(NotificationRequest $request,$id){
        $notification = Notification::findOrFail($id);
        $notification->update($request->all());
        return redirect()->route('admin.notification.index');
    }
    
    public function notificationDelete($id){
        $notification = Notification::findOrFail($id);
        $notification->delete();
        
        return redirect()->route('admin.notification.index');
    }
    public function list() {
        $today = Carbon::today();
        $notifications = Notification::whereDate('start_at','<=', $today)->whereDate('end_at', '>=', $today)->get();
        // after_today $user = User::where('id', 1)->where('score', 100)->get();
        return view('work.notification.list', compact('notifications'));
    }

    public function notification_detail($id){
        $notification = Notification::findOrFail($id);
        return view('work.notification.detail', compact('notification'));
    }

}
