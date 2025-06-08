<?php

namespace App\Http\Controllers;

use App\Models\Notice;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::latest()->get();
        return view('notice.index', compact('notices'));
    }

    public function detail($id)
    {
       $notice = Notice::findOrFail($id);
        return view('notice.detail', compact('notice'));
    }
}