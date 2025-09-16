<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsRegisterUpdate extends Controller
{
 
    public function store(NewsRegisterRequest $request)
    {
        $data = $request->validated();
        News::create($data);

        return redirect()->route('news.index')->with('success', 'お知らせを登録しました。');
    }

    public function update(NewsUpdateRequest $request, News $news)
    {
        $data = $request->validated();
        $news->update($data);

        return redirect()->route('news.index')->with('success', 'お知らせを更新しました。');
    }
}