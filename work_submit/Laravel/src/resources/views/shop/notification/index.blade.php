<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お知らせ一覧</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
    <div class="notification_container">
        <h1 class="notification_title">お知らせ一覧</h1>
        @foreach($notifications as $notification)
        <div notification_list>
            <p>{{$notification->start_at->format('Y/m/d')}}&nbsp;&nbsp;
                <a href="{{route('notification.detail', ['notification' => $notification->id])}}" class="blue_link">{{$notification->title}}</a></p>
        </div>

        @endforeach
        <a class="blue_link" href="{{route('shop')}}">トップへ戻る</a>
    </div>
</body>
</html>