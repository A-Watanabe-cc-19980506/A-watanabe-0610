<html>
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
  </head>
  <body>
    <h1>お知らせ一覧</h1>
    <div class="notification_body">
    @foreach($notifications as $notification)
    <div class="noti_body">
      <p class="noti_date">{{ $notification->start_at->format('Y/m/d') }}</p>
      <a class="notification_url" href="{{ route('notification.show', $notification->id) }}">{{ $notification->title }}</a>
    </div>
    @endforeach
    </div>
    <a href="{{ route('top') }}">トップへ戻る</a>
  </body>
</html>