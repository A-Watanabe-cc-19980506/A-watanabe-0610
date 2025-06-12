<html>
@extends('layouts.head')
@section('title', 'お知らせ一覧')
@section('css', asset('css/top.css'))

<body>
    <h1>お知らせ一覧</h1>
    <div>
        @foreach ($notices as $notice)
            <div>
                <p class="shot">{{ str_replace('-', '/', $notice->start_at)}}&nbsp;&nbsp;<a
                        href="{{ Route('top_notice_detail', $notice->id) }}">{{ $notice->title }}</a>
                </p>
            </div>
        @endforeach
    </div>
    <a href="{{ Route('top') }}">トップへ戻る</a>
</body>

</html>