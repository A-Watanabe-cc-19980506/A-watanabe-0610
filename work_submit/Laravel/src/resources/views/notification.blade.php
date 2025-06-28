<?php
//dd($notification_info);
?>
<html>
    <head>
        <title>お知らせ一覧</title>
        <link rel="stylesheet" href="{{ asset('/css/notification.css') }}">
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        <?php for($i = 0; $i < count($notification_info)-1; $i++): ?>
        <div>
            <div>
                <p><?php echo $notification_info['created_at'][$i]; ?>&nbsp;&nbsp;<a href="{{route('notification', ['notification_id' => $i])}}">
                <?php 
                    if(mb_strlen($notification_info[$i]['title'],'UTF-8') > 25){
                        $title = mb_substr($notification_info[$i]['title'],0,25);
                        echo $title.'…' ;
                    }else{
                        echo $notification_info[$i]['title'];
                    }
                ;?></a></p>
            </div>
        </div>
        <?php endfor;?>
        <a href="{{route('users_top')}}">トップへ戻る</a>
    </body>
    <script src="{{ asset('/js/text_limit.js') }}"></script>
</html>