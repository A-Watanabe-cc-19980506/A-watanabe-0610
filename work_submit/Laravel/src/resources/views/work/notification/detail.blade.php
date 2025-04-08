<html>
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/work.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
  </head>
  <body>
    <h1>{{$notification->title}}</h1>
    <p>{!! nl2br(($notification->text)) !!}</p>
    <a href="{{route('notification.list')}}">お知らせ一覧へ戻る</a>
  </body>
</html>