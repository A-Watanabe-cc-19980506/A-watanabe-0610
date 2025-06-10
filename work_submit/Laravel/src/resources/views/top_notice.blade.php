<html>
@extends('layouts.head')
@section('title', 'お知らせ一覧')

<body>
    <h1>お知らせ一覧</h1>
    <div>
        @foreach ($notifications as $notice)
            <div>
                <p>{{ str_replace('-', '/', $notice->start_at)}}&nbsp;&nbsp;<a
                        href="{{ Route('top_notice_detail', $notice->id) }}">{{ $notice->title }}</a>
                </p>
            </div>
        @endforeach
    </div>
    <a href="{{ Route('top') }}">トップへ戻る</a>
</body>

</html>