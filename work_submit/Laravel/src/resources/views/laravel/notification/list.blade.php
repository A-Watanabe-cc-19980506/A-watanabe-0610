<html>
    <head>
        <title>お知らせ一覧</title>
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        <div>
            @if(empty($notifications))
                <div>
                    @foreach($notifications as $notification)
                        <p>{{ Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') }}&nbsp;&nbsp;
                            <a href="{{ route('laravel.showNotificationDetail',$notification->id) }}">{{ $notification->title }}</a>
                        </p>
                    @endforeach
                </div>
            @endif
        </div>
        <a href="{{ route('laravel.index') }}">トップへ戻る</a>
    </body>
</html>