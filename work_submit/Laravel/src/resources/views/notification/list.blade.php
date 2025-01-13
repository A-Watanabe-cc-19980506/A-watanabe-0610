<html>
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/notification.css') }}">
  </head>
  <body>
    <h1>お知らせ一覧</h1>
    @foreach($notifications as $notification)
      <div>
        <p>
          <span>{{ now()->format('Y/m/d') }}</ｓ>
          <a href="{{ route('notification.show', $notification->id) }}">{{ $notification->title }}</a>
        </p>
      </div>
    @endforeach
    <a href="{{ route('top') }}">トップへ戻る</a>
  </body>
</html>