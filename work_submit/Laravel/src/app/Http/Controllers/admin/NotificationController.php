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

        $notificationInfo = [
          'id' => $id,
          'title' => $title, 
          'text' => $text,
          'start' => $start,
          'end' => $end
        ];

        return view('admin.notification.list',['notificationInfo' => $notificationInfo]);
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
   
        $notificationInfo = [
          'id' => $id,
          'title' => $title, 
          'text' => $text,
          'start' => $start,
          'end' => $end
        ];
   
          return view('admin.notification.list',['notificationInfo' => $notificationInfo]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $request
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$notification)
    {
        $recordInfo = Notification::where('id',$notification)->first();

        return view('admin.notification.show',['recordInfo' => $recordInfo]);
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
   
        $notificationInfo = [
          'id' => $id,
          'title' => $title, 
          'text' => $text,
          'start' => $start,
          'end' => $end
        ];

        return view('admin.notification.list',['notificationInfo' => $notificationInfo]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$notification)
    {
        $recordInfo = Notification::where('id',$notification)->first();
        $recordInfo->forceDelete();

        //連想配列定義
        $id = Notification::all()->pluck('id')->toArray();
        $title = Notification::all()->pluck('title')->toArray();
        $text = Notification::all()->pluck('text')->toArray();
        $start = Notification::all()->pluck('start_at')->toArray();
        $end = Notification::all()->pluck('end_at')->toArray();
   
        $notificationInfo = [
          'id' => $id,
          'title' => $title, 
          'text' => $text,
          'start' => $start,
          'end' => $end
        ];

        return view('admin.notification.list',['notificationInfo' => $notificationInfo]);
    }
}