<html>
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/admin_notification.css') }}">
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
      @foreach($notifications as $notification)
      <tr>
        <td>{{ $notification->id }}</td>
        <td>{{ $notification->title }}</td>
        <td>{{ $notification->start_day }}</td>
        <td>{{ $notification->end_day }}</td>
        <td>
          <a href="{{ route('notifications.show', $notification->id) }}">
            詳細
          </a>
        </td>
        <td>
          <a href="{{ route('notifications.destroy', $notification->id) }}"
             onclick="return confirm('削除しますか？')">
            削除
          </a>
        </td>
      </tr>
      @endforeach
    </table>
    <br>
    <a href="{{ route('notifications.create') }}">お知らせ登録</a>
    <br><br>
    <a href="/admin">戻る</a>
  </body>
</html>
