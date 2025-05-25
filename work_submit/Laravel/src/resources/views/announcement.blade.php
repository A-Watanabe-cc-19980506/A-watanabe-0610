<html>
    <head>
        <title>お知らせ一覧</title>
        <link rel="stylesheet" href="{{ asset('/css/anc_list.css') }}">
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        <?php for($i = 0; $i < count($Notification_info)-1; $i++): ?>
        <div>
            <div>
                <p><?php echo $Notification_info['created_at'][$i]; ?>&nbsp;&nbsp;<a href="{{route('announcement_detail',['id' => $i])}}">
                <?php 
                    if(mb_strlen($Notification_info[$i]['title']) > 50){
                        $title = mb_substr($Notification_info[$i]['title'],0,50);
                        echo $Notification_info[$i]['title'].'…' ;
                    }else{
                        echo $Notification_info[$i]['title'];
                    }
                ;?></a></p>
            </div>
        </div>
        <?php endfor;?>
        <a href="{{route('back')}}">トップへ戻る</a>
    </body>
    <script src="{{ asset('/js/text_limit.js') }}"></script>
</html>