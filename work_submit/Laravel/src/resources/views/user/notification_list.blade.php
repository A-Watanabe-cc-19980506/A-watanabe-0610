@extends('layouts.app')

@section('title', 'お知らせ一覧')
@section('head')
  <link rel="stylesheet" href="{{ asset('css/list.css') }}">
@endsection
@section('content')
  <h1 class="h1">お知らせ一覧</h1>
  <div>
    @foreach($notifications as $notification)
      <div>
        <p>
          {{ \Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') }}
          &nbsp;&nbsp;
          <a href="{{ route('notifications.show', $notification->id) }}">
            {{ Str::limit($notification->title, 20, '…') }}
          </a>
        </p>
      </div>
    @endforeach
  </div>
  <a href="{{ route('user.dashboard') }}">トップへ戻る</a>
@endsection
