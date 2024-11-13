<html>
    <head>
        <title>お知らせ一覧</title>
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        @foreach($notification_list as $notification)
            <div>
                <p>
                    {{ $notification->created_at->format('Y/m/d') }}&nbsp;&nbsp;
                    <a href="{{ route('user.notification.detail',['id'=>$notification->id]) }}" class="notification-title">{{$notification->title}}</a>
                </p>
            </div>
        @endforeach
        <a href="{{ route('user.top')}}">トップへ戻る</a>
    </body>
</html>