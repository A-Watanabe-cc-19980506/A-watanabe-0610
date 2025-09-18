
<html>
    <head>
        <title>お知らせ一覧</title>
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        @if($notifications->isEmpty())
        <p>現在、お知らせはありません。</p>
    @else
        <ul>
            @foreach($notifications as $notification)
                    <p>
                    <span class="notification-date">{{ $notification->created_at->format('Y/m/d') }}</span>
                    <a href="{{ route('notification.show', $notification->id) }}">{{ mb_strimwidth($notification->title, 0, 100, "...") }}</a>
                    </p>
            @endforeach
        </ul>
    @endif
        <a href="{{ route('home') }}">トップへ戻る</a>
    </body>
</html>