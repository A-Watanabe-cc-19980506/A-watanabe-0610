<html>
    <head>
        <title>お知らせ一覧</title>
        <link rel="stylesheet" href="{{ asset('/css/notification.css') }}">
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        <?php for($i = 0; $i < count($notificationInfo)-1; $i++): ?>
        <div>
            <div>
                <p>
                    <?php echo $notificationInfo['created_at'][$i]; ?>&nbsp;&nbsp;<a href="{{route('notifications.show', ['id' => $notificationInfo[$i]['id']])}}">
                    <?php
                        if(mb_strlen($notificationInfo[$i]['title'],'UTF-8') > 25){
                            $title = mb_substr($notificationInfo[$i]['title'],0,25);
                            echo $title.'…' ;
                        }else{
                            echo $notificationInfo[$i]['title'];
                        }
                    ;?></a>
                </p>
            </div>
        </div>
        <?php endfor;?>
        <a href="{{route('index')}}">トップへ戻る</a>
    </body>
    <script src="{{ asset('/js/text_limit.js') }}"></script>
</html>