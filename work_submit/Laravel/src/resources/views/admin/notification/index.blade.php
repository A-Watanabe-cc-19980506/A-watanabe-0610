<html>
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="widdiv=device-widdiv,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <table class="notification_table">
      <tr class="notification_table_title">
        <th>お知らせid</th>
        <th>タイトル</th>
        <th>開始日</th>
        <th>終了日</th>
        <th>詳細</th>
        <th>削除</th>
      </tr>
      @foreach ($notifications as $notification)
      <tr class="notification_table_title">
          <td>{{ $notification->id }}</td>
          <td>{{ $notification->title}}</td>
          <td>{{ $notification->start_at }}</td>
          <td>{{ $notification->end_at }}</td>
          <td><a href="{{ route('admin.notification.detail', $notification->id )}}">詳細</a></td>
          <td>
            <form action="{{ route('admin.notification.delete', $notification->id) }}" method="POST">
              @csrf
              @method('DELETE')
              <button type="submit" class="notification_delete">削除</button>
            </form>
          </td>
      </tr>
      @endforeach
</table>
    <a href="{{route('admin.index')}}">戻る</a>
    <!-- <script src="{{ asset('js/notification_delete.js') }}"></script> -->
  </body>
</html>