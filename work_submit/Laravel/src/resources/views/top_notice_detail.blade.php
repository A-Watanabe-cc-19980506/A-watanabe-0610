<html>
@extends('layouts.head')
@section('title', 'お知らせ詳細')

<body>
    <h1 style="overflow-wrap:anywhere;">{{ $notifications->title }}</h1>
    <div>
        <div>
            <p style="overflow-wrap:anywhere;">{!! nl2br(e($notifications->text)) !!}</p>
        </div>
    </div>
    <a href="{{ Route('top_notice') }}">お知らせ一覧に戻る</a>
</body>

</html>