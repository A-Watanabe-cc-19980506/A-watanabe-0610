<html>
@extends('layouts.head')
@section('title', 'お知らせ詳細')
@section('css',asset('css/top.css'))
<body>
    <h1 class="turn">{{ $notifications->title }}</h1>
    <div>
        <div>
            <p class="turn">{!! nl2br(e($notifications->text)) !!}</p>
        </div>
    </div>
    <a href="{{ Route('top_notice') }}">お知らせ一覧に戻る</a>
</body>

</html>