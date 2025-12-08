<html>
    <head>
        <title>お知らせ一覧</title>
        <link rel="stylesheet" href="{{asset('css/top.css')}}">
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        <div>
            @foreach($notifications as $notification)
            <div class="notification_list">
                <p class="start_date">{{$notification->start_date}}</p>
                <a class="notification_title" href="{{route('notification.detail', ['notification' => $notification->id])}}">{{$notification->title}}</a>
            </div>
            @endforeach
        </div>
        <a href="/">トップへ戻る</a>
    </body>
</html>

