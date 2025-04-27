<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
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
    $id_data = Notification::all()->pluck('id')->toArray();
    $title_data = Notification::all()->pluck('title')->toArray();
    $text_data = Notification::all()->pluck('text')->toArray();
    $start_list = Notification::all()->pluck('start_at')->toArray();
    $end_list = Notification::all()->pluck('end_at')->toArray();

    $Notification_info = [];
    $Notification_info['id_data'] = $id_data;
    $Notification_info['title_data'] = $title_data;
    $Notification_info['text_data'] = $text_data;
    $Notification_info['start_list'] = $start_list;
    $Notification_info['end_list'] = $end_list;
      
      return view('admin.notification.list',['Notification_info' => $Notification_info]);
    }

    public function list(){
        //連想配列定義
        $id_data = Notification::all()->pluck('id')->toArray();
        $title_data = Notification::all()->pluck('title')->toArray();
        $text_data = Notification::all()->pluck('text')->toArray();
        $start_list = Notification::all()->pluck('start_at')->toArray();
        $end_list = Notification::all()->pluck('end_at')->toArray();

        $Notification_info = [];
        $Notification_info['id_data'] = $id_data;
        $Notification_info['title_data'] = $title_data;
        $Notification_info['text_data'] = $text_data;
        $Notification_info['start_list'] = $start_list;
        $Notification_info['end_list'] = $end_list;
        return view('admin.notification.list',['Notification_info' => $Notification_info]);
    }

    public function detail(Request $request){
      $id = $request -> input('id');
      //dd($id);
      $id_data = Notification::all()->pluck('id')->toArray();
      $notification_id = $id_data[$id];
      //dd($notification_id);
      $record_info = Notification::where('id',$notification_id)->first();
      //dd($record_info);
      return view('admin.notification.detail',['record_info' => $record_info]);
    }

    public function update(NotificationRequest $request){
      //dd($request);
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

      $Notification_info = [];
      $Notification_info['id_data'] = $id_data;
      $Notification_info['title_data'] = $title_data;
      $Notification_info['text_data'] = $text_data;
      $Notification_info['start_list'] = $start_list;
      $Notification_info['end_list'] = $end_list;
  
      return view('admin.notification.list',['Notification_info' => $Notification_info]);
    }
  
    public function delete(Request $request){
      $id = $request -> input('id');
      //dd($id);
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

      $Notification_info = [];
      $Notification_info['id_data'] = $id_data;
      $Notification_info['title_data'] = $title_data;
      $Notification_info['text_data'] = $text_data;
      $Notification_info['start_list'] = $start_list;
      $Notification_info['end_list'] = $end_list;

      return view('admin.notification.list',['Notification_info' => $Notification_info]);
    }
}
