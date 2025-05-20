<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsValidation;
use Illuminate\Http\Request;
use App\Models\Notification;

use Illuminate\Support\Facades\DB;

class NewsController extends Controller
{
    public function add()
    {
        return view('admin.news.add_n');
    }

    public function addValidation(NewsValidation $request)
    {
        $notifications = new Notification();
        $notifications->title = $request->title;
        $notifications->text = $request->text;
        $notifications->start_at = $request->start;
        $notifications->end_at = $request->end;
        $notifications->save();

        $notification = Notification::all();

        return view('admin.news.list_n', ['notification' => $notification]);
    }

    public function softdelete(request $request)
    {
        Notification::where('id', $request->n_id)->delete();
        return redirect()->route('admin.news.list_n.redirect');
    }

    public function redirect()
    {
        $notification = Notification::all();
        return view('admin.news.list_n', ['notification' => $notification]);
    }

    public function detail($id)
    {
        $notification = Notification::find($id);

        return view('admin.news.detail', ['notification' => $notification]);
    }

    public function update(NewsValidation $request, $id)
    {

        $data = Notification::find($id);
        $data->title = $request->title;
        $data->text = $request->text;
        $data->start_at = $request->start;
        $data->end_at = $request->end;
        $data->save();
        return redirect()->route('admin.news.list_n.redirect');
    }
}
