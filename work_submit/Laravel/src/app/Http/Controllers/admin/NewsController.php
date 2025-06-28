<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreNewsRequest;
use App\Http\Requests\UpdateNewsRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        if (!Auth::check() || Auth::user()->role != '1') {
            return redirect()->route('shop')
                ->withErrors(['authorization' => 'この操作を実行する権限がありません。']);
        }
        $notifications = Notification::all();
        return view('admin.news.newsAll', compact('notifications'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(){
        if (!Auth::check() || Auth::user()->role != '1') {
            return redirect()->route('shop')
                ->withErrors(['authorization' => 'この操作を実行する権限がありません。']);
        }
        $notifications = Notification::all();
        return view('admin.news.newsAdd', compact('notifications'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreNewsRequest $request){
        $validatedData = $request->validated();
        Notification::create($validatedData);
        // $categories = Category::all()->toArray();
        // return view('admin.product.add', compact('categories'));
        return redirect()->route('admin.news')
        ->with('success_message', '商品を登録しました。');
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id){
        if (!Auth::check() || Auth::user()->role != '1') {
            return redirect()->route('shop')
                ->withErrors(['authorization' => 'この操作を実行する権限がありません。']);
        }
        try {
            $notification = Notification::findOrFail($id);
            return view('admin.news.newsEdit', compact('notification'));
        } catch (\Exception $e) {
            return redirect()->route('admin.news')
                ->with('error_message', 'お知らせが見つかりません。');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateNewsRequest $request, $id)
    {
        try {
            $notification = Notification::findOrFail($id);
            $validatedData = $request->validated();
            $notification->update($validatedData);
            return redirect()->route('admin.news')
                ->with('success_message', 'お知らせを更新しました。');
        } catch (\Exception $e) {
            return redirect()->route('admin.news')
                ->with('error_message', 'お知らせが見つかりません。');
        }
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $notification = Notification::findOrFail($id);
            $notification->delete();
            return redirect()->route('admin.news')
                ->with('success_message', 'お知らせを削除しました。');
        } catch (\Exception $e) {
            return redirect()->route('admin.news')
                ->with('error_message', 'お知らせが見つかりません。');
        }
    }
}
