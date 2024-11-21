<html>
    <head>
        <title>お知らせ一覧</title>
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        @foreach($notifications as $notifications)
            <div>
                <p>
                    {{ $notifications->created_at->format('Y/m/d') }}&nbsp;&nbsp;
                    <a href="{{ route('user.notification.detail',['id'=>$notifications->id]) }}" class="notification-title">{{$notifications->title}}</a>
                </p>
            </div>
        @endforeach
        <a href="{{ route('user.top')}}">トップへ戻る</a>
    </body>
</html>