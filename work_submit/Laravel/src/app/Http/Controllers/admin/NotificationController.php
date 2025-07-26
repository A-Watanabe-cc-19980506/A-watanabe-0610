<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Http\Requests\NotificationRequest;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //連想配列定義
        $id = Notification::all()->pluck('id')->toArray();
        $title = Notification::all()->pluck('title')->toArray();
        $text = Notification::all()->pluck('text')->toArray();
        $start = Notification::all()->pluck('start_at')->toArray();
        $end = Notification::all()->pluck('end_at')->toArray();

        $notification_info = [
          'id' => $id,
          'title' => $title, 
          'text' => $text,
          'start' => $start,
          'end' => $end
        ];

        return view('admin.notification.list',['notification_info' => $notification_info]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.notification.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(NotificationRequest $request)
    {
        Notification::create([
            "title" =>  $request -> get('title'),
            "text" => $request -> get('text'),
            "start_at" => $request -> get('start_at'),
            "end_at" => $request -> get('end_at')
          ]);
   
        //連想配列定義
        $id = Notification::all()->pluck('id')->toArray();
        $title = Notification::all()->pluck('title')->toArray();
        $text = Notification::all()->pluck('text')->toArray();
        $start = Notification::all()->pluck('start_at')->toArray();
        $end = Notification::all()->pluck('end_at')->toArray();
   
        $notification_info = [
          'id' => $id,
          'title' => $title, 
          'text' => $text,
          'start' => $start,
          'end' => $end
        ];
   
          return view('admin.notification.list',['notification_info' => $notification_info]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $request
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$notification)
    {
        $record_info = Notification::where('id',$notification)->first();

        return view('admin.notification.show',['record_info' => $record_info]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(NotificationRequest $request, $notification)
    {
        $notification = Notification::where('id',$notification)->first();
        $notification->update([  
            "text" => $request->text,  
            "title" => $request->title,
            "start_at" => $request->start_at, 
            "end_at" => $request->end_at,   
        ]);

        //連想配列定義
        $id = Notification::all()->pluck('id')->toArray();
        $title = Notification::all()->pluck('title')->toArray();
        $text = Notification::all()->pluck('text')->toArray();
        $start = Notification::all()->pluck('start_at')->toArray();
        $end = Notification::all()->pluck('end_at')->toArray();
   
        $notification_info = [
          'id' => $id,
          'title' => $title, 
          'text' => $text,
          'start' => $start,
          'end' => $end
        ];

        return view('admin.notification.list',['notification_info' => $notification_info]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$notification)
    {
        $record_info = Notification::where('id',$notification)->first();
        $record_info->forceDelete();

        //連想配列定義
        $id = Notification::all()->pluck('id')->toArray();
        $title = Notification::all()->pluck('title')->toArray();
        $text = Notification::all()->pluck('text')->toArray();
        $start = Notification::all()->pluck('start_at')->toArray();
        $end = Notification::all()->pluck('end_at')->toArray();
   
        $notification_info = [
          'id' => $id,
          'title' => $title, 
          'text' => $text,
          'start' => $start,
          'end' => $end
        ];

        return view('admin.notification.list',['notification_info' => $notification_info]);
    }
}