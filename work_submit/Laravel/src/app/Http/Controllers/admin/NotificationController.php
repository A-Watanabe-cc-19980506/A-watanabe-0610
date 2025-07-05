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
        $id_data = Notification::all()->pluck('id')->toArray();
        $title_data = Notification::all()->pluck('title')->toArray();
        $text_data = Notification::all()->pluck('text')->toArray();
        $start_list = Notification::all()->pluck('start_at')->toArray();
        $end_list = Notification::all()->pluck('end_at')->toArray();

        $Notification_info = [
          'id_data' => $id_data,
          'title_data' => $title_data, 
          'text_data' => $text_data,
          'start_list' => $start_list,
          'end_list' => $end_list
        ];

        return view('admin.notification.list',['Notification_info' => $Notification_info]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.notification.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Notification::create([
            "title" =>  $request -> get('title'),
            "text" => $request -> get('text'),
            "start_at" => $request -> get('start_at'),
            "end_at" => $request -> get('end_at')
          ]);
   
        //連想配列定義
        $id_data = Notification::all()->pluck('id')->toArray();
        $title_data = Notification::all()->pluck('title')->toArray();
        $text_data = Notification::all()->pluck('text')->toArray();
        $start_list = Notification::all()->pluck('start_at')->toArray();
        $end_list = Notification::all()->pluck('end_at')->toArray();
   
        $Notification_info = [
          'id_data' => $id_data,
          'title_data' => $title_data, 
          'text_data' => $text_data,
          'start_list' => $start_list,
          'end_list' => $end_list
        ];
   
          return view('admin.notification.list',['Notification_info' => $Notification_info]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $request
     * @return \Illuminate\Http\Response
     */
    public function show($request)
    {
        $id = $request -> input('id');
        $id_data = Notification::all()->pluck('id')->toArray();
        $notification_id = $id_data[$id];
        $record_info = Notification::where('id',$notification_id)->first();

        return view('admin.notification.detail',['record_info' => $record_info]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $notification = Notification::where('id',$request->id)->first();
        $notification->update([  
            "text" => $request->text,  
            "title" => $request->title,
            "start_at" => $request->start_at, 
            "end_at" => $request->end_at,   
        ]);

        //連想配列定義
        $id_data = Notification::all()->pluck('id')->toArray();
        $title_data = Notification::all()->pluck('title')->toArray();
        $text_data = Notification::all()->pluck('text')->toArray();
        $start_list = Notification::all()->pluck('start_at')->toArray();
        $end_list = Notification::all()->pluck('end_at')->toArray();

        $Notification_info = [
            'id_data' => $id_data,
            'title_data' => $title_data, 
            'text_data' => $text_data,
            'start_list' => $start_list,
            'end_list' => $end_list
        ];

        return view('admin.notification.list',['Notification_info' => $Notification_info]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy($request)
    {
        $id = $request -> input('id');
        $id_data = Notification::all()->pluck('id')->toArray();
        $notification_id = $id_data["$id"];
        $record_info = Notification::where('id',$notification_id)->first();
        $record_info->forceDelete();

        //連想配列定義
        $id_data = Notification::all()->pluck('id')->toArray();
        $title_data = Notification::all()->pluck('title')->toArray();
        $text_data = Notification::all()->pluck('text')->toArray();
        $start_list = Notification::all()->pluck('start_at')->toArray();
        $end_list = Notification::all()->pluck('end_at')->toArray();

        $Notification_info = [
            'id_data' => $id_data,
            'title_data' => $title_data, 
            'text_data' => $text_data,
            'start_list' => $start_list,
            'end_list' => $end_list
        ];

        return view('admin.notification.list',['Notification_info' => $Notification_info]);
    }
}