<?php
//dd($Notification_info);
?>
<html>
    <head>
        <title>お知らせ一覧</title>
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        <?php for($i = 0; $i < count($Notification_info)-2; $i++): ?>
        <div>
            <div>
                <p><?php echo $Notification_info['created_at'][$i]; ?>&nbsp;&nbsp;<a href="{{route('announcement_detail',['id' => $i,'auth' => $Notification_info['auth']])}}"><?php echo $Notification_info[$i]['title']; ?></a></p>
            </div>
        </div>
        <?php endfor;?>
        <a href="{{route('back',['auth' => $Notification_info['auth']])}}">トップへ戻る</a>
    </body>
</html>