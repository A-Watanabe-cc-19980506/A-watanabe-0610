<html>
  <head>
    <title>お知らせ一覧詳細</title>
    <link rel="stylesheet" href="{{ asset('css/work.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
  </head>
  <body>
<h1>お知らせ一覧</h1>
<div>
  @foreach($notifications as $notification)
  <p class="notification_list_title">{{$notification->start_at}}
    <a href="{{ route('notification.detail', $notification->id) }}">{{$notification->title}}</a>
  </p>
  @endforeach
</div>
    <a href="{{ route('work.index') }}">トップへ戻る</a>
</body>
</html>