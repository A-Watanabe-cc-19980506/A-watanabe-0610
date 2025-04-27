<?php
//dd($Notification_info);
?>
<html>
    <head>
        <title>お知らせ詳細</title>
    </head>
    <body>
        <h1 style="overflow-wrap:anywhere;"><?php echo $Notification_info['title']; ?></h1>
        <div>
            <p><?php echo $Notification_info['text']; ?></p>
        </div>
        <a href="{{route('announcement_list',['auth' => $Notification_info['auth']])}}">お知らせ一覧へ戻る</a>
    </body>
</html>