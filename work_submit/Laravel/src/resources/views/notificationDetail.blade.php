<html>
    <head>
        <title>お知らせ詳細</title>
    </head>
    <body>
        <h1 style="overflow-wrap:anywhere;"><?php echo $notificationInfo['title']; ?></h1>
        <div>
            <p>{!! nl2br($notificationInfo['text']) !!}</p>
        </div>
        <a href="{{route('notifications.index')}}">お知らせ一覧へ戻る</a>
    </body>
</html>