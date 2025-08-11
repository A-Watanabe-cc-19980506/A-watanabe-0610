<html>
  <head>
    <title>お知らせ詳細</title>
  </head>
  <body>
    <h1>{{ $notification->title }}</h1>
    <div>
      <p>{!! nl2br(e($notification->text)) !!}</p>
    </div>
    <a href="{{ route('notification.list') }}">お知らせ一覧に戻る</a>
  <body>
</html>