@extends('layouts.app')
@section('title' , 'お知らせ詳細')
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
@endsection

@section('content')
    <h1 style="word-break: break-all;">{{$notification->title}}</h1>
    <div>
        <p style="word-break: break-all;">{!! nl2br(htmlspecialchars($notification->text)) !!}</p>
    </div>
    <a href="{{route('user.notification.list')}}">お知らせ一覧へ戻る</a>
@endsection