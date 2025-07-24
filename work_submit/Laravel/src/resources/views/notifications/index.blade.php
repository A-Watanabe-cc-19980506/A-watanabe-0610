@extends('layouts.app')
@section('title' , 'お知らせ一覧')
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
@endsection

@section('content')
    <h1>お知らせ一覧</h1>
    <div>
        @foreach($notifications as $notification)
        <div>
            <p>
                {{\Carbon\Carbon::parse($notification->start_at)->format('Y/m/d')}}
                <a href="{{route('user.notification.detail',$notification->id)}}">{{Str::limit($notification->title , 70, '...')}}</a>
            </p>
        </div>
        @endforeach
    </div>
    <a href="{{route('user.top')}}">トップへ戻る</a>
@endsection