<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::all();
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        News::create($request->only([
            'title',
            'body',
            'start_date',
            'end_date'
        ]));

        return redirect()->route('admin.news.index');
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        $news = News::findOrFail($id);

        $news->update($request->only([
            'title',
            'body',
            'start_date',
            'end_date'
        ]));

        return redirect()->route('admin.news.index');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);
        $news->delete();

        return redirect()->route('admin.news.index');
    }
}
