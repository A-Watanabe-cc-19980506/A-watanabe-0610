<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Requests\NotificationRequest;

class NotificationController extends Controller
{
    public function add(){

        return view('admin.notification.add');
    }

    public function regist(NotificationRequest $request){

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
      'id_data' => $id,
      'title_data' => $title, 
      'text_data' => $text,
      'start_list' => $start,
      'end_list' => $end
    ];
      
      return view('admin.notification.list',['notification_info' => $notification_info]);
    }

    public function list(){
        //連想配列定義
        $id = Notification::all()->pluck('id')->toArray();
        $title = Notification::all()->pluck('title')->toArray();
        $text = Notification::all()->pluck('text')->toArray();
        $start = Notification::all()->pluck('start_at')->toArray();
        $end = Notification::all()->pluck('end_at')->toArray();

        $notification_info = [
          'id_data' => $id,
          'title_data' => $title, 
          'text_data' => $text,
          'start_list' => $start,
          'end_list' => $end
        ];
        
        return view('admin.notification.list',['notification_info' => $notification_info]);
    }

    public function detail(Request $request){
      $id = Notification::all()->pluck('id')->toArray();
      $notification_id = $id[$request -> input('id')];
      $record_info = Notification::where('id',$notification_id)->first();
      
      return view('admin.notification.detail',['record_info' => $record_info]);
    }

    public function update(NotificationRequest $request){
      $notification = Notification::where('id',$request->id)->first();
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
  
    public function delete(Request $request){
      $id = Notification::all()->pluck('id')->toArray();
      $notification_id = $id[$request -> input('id')];
      $record_info = Notification::where('id',$notification_id)->first();
      $record_info->forceDelete();

      //連想配列定義
      $title = Notification::all()->pluck('title')->toArray();
      $text = Notification::all()->pluck('text')->toArray();
      $start = Notification::all()->pluck('start_at')->toArray();
      $end = Notification::all()->pluck('end_at')->toArray();

      $notification_info = [
        'id_data' => $id,
        'title_data' => $title, 
        'text_data' => $text,
        'start_list' => $start,
        'end_list' => $end
      ];

      return view('admin.notification.list',['notification_info' => $notification_info]);
    }
}
