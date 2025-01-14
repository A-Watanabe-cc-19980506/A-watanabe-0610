<html>
  <head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('css/notification.css') }}">
  </head>
  <body>
    <h1>{{ $notification->title }}</h1>
    <div>
      <p style="white-space: pre-line;">{{ $notification->text }}</p>
    </div>
    <a href="{{ route('notification.list') }}">お知らせ一覧へ戻る</a>
  </body>
</html>