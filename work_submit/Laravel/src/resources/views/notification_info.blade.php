<html>
    <head>
        <title>お知らせ詳細</title>
    </head>
    <body>
        <h1 style="overflow-wrap:anywhere;"><?php echo $notification_info['title']; ?></h1>
        <div>
            <p>{!! nl2br($notification_info['text']) !!}</p>
        </div>
        <a href="{{route('notifications')}}">お知らせ一覧へ戻る</a>
    </body>
</html>