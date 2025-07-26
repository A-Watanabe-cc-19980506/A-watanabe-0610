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
      <?php for($i = 0; $i < count($notification_info['id']); $i++): ?>
        <tr>
          <td><?php echo $notification_info['id'][$i]; ?></td>
          <td><?php 
          if(mb_strlen($notification_info['title'][$i],'UTF-8') > 7){
            $title = mb_substr($notification_info['title'][$i],0,7);
            echo $title.'…' ;
          }else{
            echo $notification_info['title'][$i] ;}
          ?></td>
          <td><?php echo $notification_info['start'][$i]; ?></td>
          <td><?php echo $notification_info['end'][$i]; ?></td>
          <td><a href="{{ route('admin.notifications.show',['notification' => $notification_info['id'][$i]])}}">詳細</a></td>
          <td>
            <div class="blank"></div>
            <form method="post" action="{{ route('admin.notifications.destroy',['notification' => $notification_info['id'][$i]])}}" enctype="multipart/form-data">
              @csrf
              @method('DELETE')
              <input class="delete" type="submit" value="削除" onclick="return confirm('削除しますか？')">
            </form>
          </td>
        </tr>
      <?php endfor;?>
    </table>
    <a href="{{ route('admin.index')}}">戻る</a>
  </body>
</html>