<html>
    <head>
        <title>お知らせ一覧</title>
        <link rel="stylesheet" href="{{ asset('css/admin_notification.css') }}">
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        <div>
            <div>
                @foreach($notifications as $notification)
                <p>{{ $notification->start_at }}&nbsp;&nbsp;
                    <a  class="notification_name_td" href="{{ route('notifications.show', $notification->id) }}">
                        {{ $notification->title }}</a>
                </p>
                @endforeach
            </div>
        </div>
        <a href="{{ route('home') }}">トップへ戻る</a>
    </body>
</html>