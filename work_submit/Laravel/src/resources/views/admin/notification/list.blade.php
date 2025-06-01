<html>
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/notification_list.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <table class="notification_table">
      <tr>
        <th>お知らせid</th>
        <th>タイトル</th>
        <th>開始日</th>
        <th>終了日</th>
        <th>詳細</th>
        <th>削除</th>
      </tr>
      <?php for($i = 0; $i < count($Notification_info['id_data']); $i++): ?>
        <tr>
          <td><?php echo $Notification_info['id_data'][$i]; ?></td>
          <td><?php 
          if(mb_strlen($Notification_info['title_data'][$i],'UTF-8') > 7){
            $title = mb_substr($Notification_info['title_data'][$i],0,7);
            echo $title.'…' ;
          }else{
            echo $Notification_info['title_data'][$i] ;}
          ?></td>
          <td><?php echo $Notification_info['start_list'][$i]; ?></td>
          <td><?php echo $Notification_info['end_list'][$i]; ?></td>
          <td><a href="{{ route('admin.notification.detail',"id=$i")}}">詳細</a></td>
          <td>
            <div class="blank"></div>
            <form method="post" action="{{ route('admin.notification.delete',"id=$i")}}" enctype="multipart/form-data">
              @csrf
              <input class="delete" type="submit" value="削除" onclick="return confirm('削除しますか？')">
            </form>
          </td>
        </tr>
      <?php endfor;?>
    </table>
    <a href="{{ route('admin.back')}}">戻る</a>
  </body>
</html>