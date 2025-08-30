@extends('layouts.app')

@section('title', 'お知らせ詳細')
@section('head')
  <link rel="stylesheet" href="{{ asset('css/list.css') }}">
@endsection
@section('content')
    <h1 class="h1_detail">{{ $notification->title }}</h1>
    <div>
        <p>{!! nl2br(e($notification->text)) !!}</p>
    </div>
    <a href="{{ route('notifications.index') }}">お知らせ一覧へ戻る</a>
@endsection
