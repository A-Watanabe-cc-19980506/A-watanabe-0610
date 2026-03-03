<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>お知らせ詳細</title>
  <link rel="stylesheet" href="{{ asset('css/home.index.css') }}">
</head>

<body>
  <h1>お知らせ一覧</h1>
  @foreach($notifications as $notification)
  <div class="notification_info">
    <span class="notiction_data">{{$notification->start_at}}</span>

    <a class="notiction_title" href="{{route('home.notifications.show',$notification->id)}}">
      {{$notification -> title}}
    </a>
  </div>
  @endforeach

  <a href="{{route('user')}}">トップへ戻る</a>
</body>
</html>
