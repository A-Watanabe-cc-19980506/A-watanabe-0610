<html>
  <head>
    <title>お知らせ一覧</title>
  </head>
  <body>
    <h1>お知らせ一覧</h1>
    <div>
    @foreach($notifications as $notification)
      <p>{{ $notification->start_at->format('Y/m/d') }}
      <a class="notification_url" href="{{ route('notification.show', $notification->id) }}">{{ $notification->title }}</a>
      </p>
    @endforeach
    </div>
    <a href="{{ route('top') }}">トップへ戻る</a>
  </body>
</html>