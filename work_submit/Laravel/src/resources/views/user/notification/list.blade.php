<html lang="ja">
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/user/notification_list.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div>
      <h1>お知らせ一覧</h1>
      @foreach($notifications as $notification)
        <p>
          {{ date('Y/m/d', strtotime($notification->created_at)) }}&nbsp;&nbsp;<a href="{{ route('user.notification.detail', [$notification->id]) }}">{{ $notification->title }}</a>
        </p>
      @endforeach      
    </div>
    <a href="{{ route('user.top') }}">トップへ戻る</a>
  </body>
</html>