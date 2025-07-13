<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お知らせ詳細</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
    <div>
        <h1 class="notification_title">{{$notification->title}}</h1>
        <p class="notification_text">{{$notification->text}}</p>
    </div>
    <a class="blue_link" href="{{route('notification.list')}}">お知らせ一覧へ戻る</a>
</body>
</html>