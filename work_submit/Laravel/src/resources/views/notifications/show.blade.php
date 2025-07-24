@extends('layouts.app')
@section('title' , 'お知らせ詳細')
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
@endsection

@section('content')
    <h1 class="notice">{{$notification->title}}</h1>
    <div>
        <p class="notice">{!! nl2br(htmlspecialchars($notification->text)) !!}</p>
    </div>
    <a href="{{route('user.notification.list')}}">お知らせ一覧へ戻る</a>
@endsection