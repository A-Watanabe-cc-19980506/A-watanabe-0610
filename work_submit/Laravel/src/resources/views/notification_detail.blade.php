<html>
    <head>
        <title>お知らせ詳細</title>
        <link rel="stylesheet" href="{{asset('css/top.css')}}">
    </head>

    <body>
        <h1 class="notification_detail">{{$notification->title}}</h1>
        <div>
            <p class="detail_content">{{$notification->content}}</p>
        </div>
        <a href="{{route('notification.list') }}">お知らせ一覧に戻る</a>
    </body>
</html>
