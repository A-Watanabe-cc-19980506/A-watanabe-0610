<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>
    <div>

        @foreach($notifications as $notification)

        <div>
            <p>
                {{\Carbon\Carbon::parse($notification->start_at)->format('Y/m/d')}}
                <a href="{{route('user.notification.detail',$notification->id)}}">{{Str::limit($notification->title , 70, '...')}}</a>
            </p>
        </div>
        @endforeach
    </div>
    <a href="{{route('user.top')}}">トップへ戻る</a>
</body>

</html>